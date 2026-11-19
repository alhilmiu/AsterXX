<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Client;
use App\Models\Service;
use App\Models\Order;
use App\Enums\QuotationStatus;
use App\Enums\OrderStatus;
use App\Enums\NumberDocumentType;
use App\Services\NumberingService;
use App\Services\CalculationService;
use App\Services\ActivityLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class QuotationController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->can('view quotations'), 403);

        $query = Quotation::with(['client', 'createdBy', 'items', 'order'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('quotation_number', 'like', "%{$s}%")
                  ->orWhere('notes', 'like', "%{$s}%")
                  ->orWhereHas('client', function ($cq) use ($s) {
                      $cq->where('name', 'like', "%{$s}%")
                         ->orWhere('client_code', 'like', "%{$s}%");
                  })
                  ->orWhereHas('items', function ($iq) use ($s) {
                      $iq->where('item_name_snapshot', 'like', "%{$s}%");
                  });
            });
        }

        $quotations = $query->paginate(15)->withQueryString();
        $statuses = QuotationStatus::cases();

        return view('admin.quotations.index', compact('quotations', 'statuses'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->can('create quotations'), 403);

        $clients = Client::where('is_active', true)->orderBy('name')->get();
        $services = Service::with('packages')->published()->orderBy('sort_order')->get();
        return view('admin.quotations.create', compact('clients', 'services'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->can('create quotations'), 403);

        $validated = $request->validate([
            'client_id'                  => 'required|exists:clients,id',
            'issue_date'                 => 'nullable|date',
            'valid_until'                => 'nullable|date',
            'discount_type'              => 'nullable|in:percentage,percent,fixed',
            'discount_value'             => 'nullable|numeric|min:0',
            'tax_rate'                   => 'nullable|numeric|min:0|max:100',
            'notes'                      => 'nullable|string',
            'terms'                      => 'nullable|string',
            'items'                      => 'required|array|min:1',
            'items.*.name'               => 'nullable|string|max:190',
            'items.*.item_name_snapshot' => 'nullable|string|max:190',
            'items.*.description'        => 'nullable|string',
            'items.*.description_snapshot' => 'nullable|string',
            'items.*.service_id'         => 'nullable|exists:services,id',
            'items.*.service_package_id' => 'nullable|exists:service_packages,id',
            'items.*.quantity'           => 'required|numeric|min:0.001',
            'items.*.unit'               => 'nullable|string|max:40',
            'items.*.unit_price'         => 'required|numeric|min:0',
        ]);

        // Ensure every item has a name
        foreach ($request->items as $idx => $item) {
            $itemName = trim((string) ($item['name'] ?? $item['item_name_snapshot'] ?? ''));
            if ($itemName === '') {
                throw ValidationException::withMessages([
                    "items.{$idx}.name" => 'Nama layanan / item wajib diisi.',
                ]);
            }
        }

        $quotation = DB::transaction(function () use ($request, $validated) {
            $subtotal = 0.00;
            $itemsPayload = [];

            foreach ($request->items as $idx => $item) {
                $qty = round((float) $item['quantity'], 3);
                $unitPrice = round((float) $item['unit_price'], 2);
                $lineSubtotal = round($qty * $unitPrice, 2);
                $subtotal = round($subtotal + $lineSubtotal, 2);

                $itemsPayload[] = [
                    'service_id'           => $item['service_id'] ?? null,
                    'service_package_id'   => $item['service_package_id'] ?? null,
                    'item_name_snapshot'   => trim((string) ($item['name'] ?? $item['item_name_snapshot'])),
                    'description_snapshot' => $item['description'] ?? $item['description_snapshot'] ?? null,
                    'quantity'             => $qty,
                    'unit'                 => $item['unit'] ?? 'unit',
                    'unit_price'           => $unitPrice,
                    'discount_type'        => null,
                    'discount_value'       => 0,
                    'discount_amount'      => 0,
                    'tax_rate'             => 0,
                    'tax_amount'           => 0,
                    'line_subtotal'        => $lineSubtotal,
                    'line_total'           => $lineSubtotal,
                    'sort_order'           => $idx + 1,
                ];
            }

            $taxRate = (float) ($validated['tax_rate'] ?? 0);
            $discountType = $validated['discount_type'] ?? null;
            if ($discountType === 'percentage') {
                $discountType = 'percent';
            }

            $calc = CalculationService::calculate(
                $subtotal,
                $discountType,
                (float) ($validated['discount_value'] ?? 0),
                $taxRate
            );

            $quotation = Quotation::create([
                'quotation_number' => NumberingService::generate(NumberDocumentType::Quotation),
                'client_id'        => $validated['client_id'],
                'created_by'       => Auth::id(),
                'status'           => QuotationStatus::Draft,
                'issue_date'       => $validated['issue_date'] ?? now()->toDateString(),
                'valid_until'      => $validated['valid_until'] ?? now()->addDays(30)->toDateString(),
                'subtotal'         => $calc['subtotal'],
                'discount_type'    => $discountType,
                'discount_value'   => $validated['discount_value'] ?? 0,
                'discount_amount'  => $calc['discount_amount'],
                'tax_enabled'      => $taxRate > 0,
                'tax_rate'         => $taxRate,
                'tax_amount'       => $calc['tax_amount'],
                'total'            => $calc['total'],
                'currency'         => 'IDR',
                'notes'            => $validated['notes'] ?? null,
                'terms'            => $validated['terms'] ?? null,
            ]);

            foreach ($itemsPayload as $it) {
                $quotation->items()->create($it);
            }

            ActivityLogger::log(
                'quotation.created',
                "Quotation {$quotation->quotation_number} dibuat untuk {$quotation->client->name}",
                $quotation,
                null,
                $quotation->toArray()
            );

            return $quotation;
        });

        return redirect()->route('admin.quotations.show', $quotation)->with('success', 'Quotation berhasil dibuat.');
    }

    public function show(Request $request, Quotation $quotation)
    {
        abort_unless($request->user()->can('view quotations'), 403);

        $quotation->load(['client', 'createdBy', 'items.service', 'order']);
        return view('admin.quotations.show', compact('quotation'));
    }

    public function edit(Request $request, Quotation $quotation)
    {
        abort_unless($request->user()->can('edit quotations'), 403);

        if ($quotation->order()->exists()) {
            return redirect()->route('admin.quotations.show', $quotation)
                ->with('error', 'Quotation yang sudah dikonversi menjadi Order tidak dapat diubah.');
        }

        $quotation->load('items');
        $clients = Client::where('is_active', true)->orWhere('id', $quotation->client_id)->orderBy('name')->get();
        $services = Service::with('packages')->published()->orderBy('sort_order')->get();

        return view('admin.quotations.edit', compact('quotation', 'clients', 'services'));
    }

    public function update(Request $request, Quotation $quotation)
    {
        abort_unless($request->user()->can('edit quotations'), 403);

        if ($quotation->order()->exists()) {
            return redirect()->route('admin.quotations.show', $quotation)
                ->with('error', 'Quotation yang sudah dikonversi menjadi Order tidak dapat diubah.');
        }

        $validated = $request->validate([
            'client_id'                  => 'required|exists:clients,id',
            'issue_date'                 => 'nullable|date',
            'valid_until'                => 'nullable|date',
            'discount_type'              => 'nullable|in:percentage,percent,fixed',
            'discount_value'             => 'nullable|numeric|min:0',
            'tax_rate'                   => 'nullable|numeric|min:0|max:100',
            'notes'                      => 'nullable|string',
            'terms'                      => 'nullable|string',
            'items'                      => 'required|array|min:1',
            'items.*.name'               => 'nullable|string|max:190',
            'items.*.item_name_snapshot' => 'nullable|string|max:190',
            'items.*.description'        => 'nullable|string',
            'items.*.description_snapshot' => 'nullable|string',
            'items.*.service_id'         => 'nullable|exists:services,id',
            'items.*.service_package_id' => 'nullable|exists:service_packages,id',
            'items.*.quantity'           => 'required|numeric|min:0.001',
            'items.*.unit'               => 'nullable|string|max:40',
            'items.*.unit_price'         => 'required|numeric|min:0',
        ]);

        foreach ($request->items as $idx => $item) {
            $itemName = trim((string) ($item['name'] ?? $item['item_name_snapshot'] ?? ''));
            if ($itemName === '') {
                throw ValidationException::withMessages([
                    "items.{$idx}.name" => 'Nama layanan / item wajib diisi.',
                ]);
            }
        }

        DB::transaction(function () use ($request, $quotation, $validated) {
            $old = $quotation->toArray();
            $subtotal = 0.00;
            $itemsPayload = [];

            foreach ($request->items as $idx => $item) {
                $qty = round((float) $item['quantity'], 3);
                $unitPrice = round((float) $item['unit_price'], 2);
                $lineSubtotal = round($qty * $unitPrice, 2);
                $subtotal = round($subtotal + $lineSubtotal, 2);

                $itemsPayload[] = [
                    'service_id'           => $item['service_id'] ?? null,
                    'service_package_id'   => $item['service_package_id'] ?? null,
                    'item_name_snapshot'   => trim((string) ($item['name'] ?? $item['item_name_snapshot'])),
                    'description_snapshot' => $item['description'] ?? $item['description_snapshot'] ?? null,
                    'quantity'             => $qty,
                    'unit'                 => $item['unit'] ?? 'unit',
                    'unit_price'           => $unitPrice,
                    'discount_type'        => null,
                    'discount_value'       => 0,
                    'discount_amount'      => 0,
                    'tax_rate'             => 0,
                    'tax_amount'           => 0,
                    'line_subtotal'        => $lineSubtotal,
                    'line_total'           => $lineSubtotal,
                    'sort_order'           => $idx + 1,
                ];
            }

            $taxRate = (float) ($validated['tax_rate'] ?? 0);
            $discountType = $validated['discount_type'] ?? null;
            if ($discountType === 'percentage') {
                $discountType = 'percent';
            }

            $calc = CalculationService::calculate(
                $subtotal,
                $discountType,
                (float) ($validated['discount_value'] ?? 0),
                $taxRate
            );

            $quotation->update([
                'client_id'       => $validated['client_id'],
                'issue_date'      => $validated['issue_date'] ?? $quotation->issue_date ?? now()->toDateString(),
                'valid_until'     => $validated['valid_until'] ?? $quotation->valid_until,
                'subtotal'        => $calc['subtotal'],
                'discount_type'   => $discountType,
                'discount_value'  => $validated['discount_value'] ?? 0,
                'discount_amount' => $calc['discount_amount'],
                'tax_enabled'     => $taxRate > 0,
                'tax_rate'        => $taxRate,
                'tax_amount'      => $calc['tax_amount'],
                'total'           => $calc['total'],
                'notes'           => $validated['notes'] ?? null,
                'terms'           => $validated['terms'] ?? null,
            ]);

            $quotation->items()->delete();
            foreach ($itemsPayload as $it) {
                $quotation->items()->create($it);
            }

            ActivityLogger::log(
                'quotation.updated',
                "Quotation {$quotation->quotation_number} diperbarui",
                $quotation,
                $old,
                $quotation->fresh()->toArray()
            );
        });

        return redirect()->route('admin.quotations.show', $quotation)->with('success', 'Quotation berhasil diperbarui.');
    }

    /**
     * Update Quotation Status (Draft, Sent, Accepted, Rejected, Expired, Cancelled)
     */
    public function updateStatus(Request $request, Quotation $quotation)
    {
        abort_unless(
            $request->user()->can('edit quotations') || $request->user()->can('send quotations'),
            403
        );

        $request->validate(['status' => 'required|string']);

        $status = QuotationStatus::from($request->status);
        $oldStatus = $quotation->status->value;
        $updateData = ['status' => $status];

        if ($status === QuotationStatus::Sent && !$quotation->sent_at) {
            $updateData['sent_at'] = now();
        } elseif ($status === QuotationStatus::Accepted && !$quotation->accepted_at) {
            $updateData['accepted_at'] = now();
        } elseif ($status === QuotationStatus::Rejected && !$quotation->rejected_at) {
            $updateData['rejected_at'] = now();
        }

        $quotation->update($updateData);

        ActivityLogger::log(
            'quotation.status_changed',
            "Status Quotation {$quotation->quotation_number} diubah dari {$oldStatus} menjadi {$status->label()}",
            $quotation
        );

        return back()->with('success', 'Status quotation berhasil diperbarui menjadi ' . $status->label() . '.');
    }

    /**
     * Convert Accepted Quotation into an Order (Max 1 Order per Quotation, Atomic Transaction)
     */
    public function convert(Request $request, Quotation $quotation)
    {
        abort_unless($request->user()->can('convert quotations'), 403);

        try {
            $order = DB::transaction(function () use ($quotation) {
                // Row-level lock to prevent double submission / race condition
                $lockedQuotation = Quotation::with('items')
                    ->where('id', $quotation->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedQuotation->order()->exists()) {
                    throw ValidationException::withMessages([
                        'quotation' => 'Quotation ini sudah pernah dikonversi menjadi Order.',
                    ]);
                }

                if ($lockedQuotation->status !== QuotationStatus::Accepted) {
                    throw ValidationException::withMessages([
                        'status' => 'Hanya Quotation berstatus Accepted (Diterima) yang dapat dikonversi menjadi Order.',
                    ]);
                }

                $order = Order::create([
                    'order_number'    => NumberingService::generate(NumberDocumentType::Order),
                    'quotation_id'    => $lockedQuotation->id,
                    'client_id'       => $lockedQuotation->client_id,
                    'created_by'      => Auth::id(),
                    'status'          => OrderStatus::Confirmed,
                    'order_date'      => now()->toDateString(),
                    'target_date'     => now()->addDays(30)->toDateString(),
                    'subtotal'        => $lockedQuotation->subtotal,
                    'discount_type'   => $lockedQuotation->discount_type,
                    'discount_value'  => $lockedQuotation->discount_value,
                    'discount_amount' => $lockedQuotation->discount_amount,
                    'tax_enabled'     => (bool) $lockedQuotation->tax_enabled,
                    'tax_rate'        => $lockedQuotation->tax_rate,
                    'tax_amount'      => $lockedQuotation->tax_amount,
                    'total'           => $lockedQuotation->total,
                    'currency'        => $lockedQuotation->currency ?? 'IDR',
                    'notes'           => $lockedQuotation->notes,
                    'confirmed_at'    => now(),
                ]);

                foreach ($lockedQuotation->items as $item) {
                    $order->items()->create([
                        'service_id'           => $item->service_id,
                        'service_package_id'   => $item->service_package_id,
                        'item_name_snapshot'   => $item->item_name_snapshot,
                        'description_snapshot' => $item->description_snapshot,
                        'quantity'             => $item->quantity,
                        'unit'                 => $item->unit ?? 'unit',
                        'unit_price'           => $item->unit_price,
                        'discount_type'        => $item->discount_type,
                        'discount_value'       => $item->discount_value ?? 0,
                        'discount_amount'      => $item->discount_amount ?? 0,
                        'tax_rate'             => $item->tax_rate ?? 0,
                        'tax_amount'           => $item->tax_amount ?? 0,
                        'line_subtotal'        => $item->line_subtotal,
                        'line_total'           => $item->line_total,
                        'sort_order'           => $item->sort_order ?? 0,
                    ]);
                }

                ActivityLogger::log(
                    'quotation.converted',
                    "Quotation {$lockedQuotation->quotation_number} berhasil dikonversi menjadi Order {$order->order_number}",
                    $order
                );

                return $order;
            });
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->with('error', collect($e->errors())->flatten()->first());
        }

        return redirect()->route('admin.orders.show', $order)->with('success', 'Quotation berhasil dikonversi menjadi Order!');
    }

    /**
     * Download or Preview Quotation as PDF
     */
    public function downloadPdf(Request $request, Quotation $quotation)
    {
        abort_unless($request->user()->can('view quotations'), 403);

        $quotation->load(['client', 'createdBy', 'items']);
        $pdf = Pdf::setOptions([
            'isPhpEnabled' => true,
            'isRemoteEnabled' => false,
            'chroot' => public_path(),
            'defaultFont' => 'DejaVu Sans',
        ])->loadView('admin.quotations.pdf', compact('quotation'))->setPaper('a4', 'portrait');

        $filename = "Quotation-{$quotation->quotation_number}.pdf";

        if ($request->boolean('stream') || $request->boolean('preview')) {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }
}
