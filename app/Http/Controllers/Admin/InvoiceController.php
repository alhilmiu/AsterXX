<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Client;
use App\Models\Order;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;
use App\Enums\PaymentMethod;
use App\Enums\NumberDocumentType;
use App\Services\NumberingService;
use App\Services\CalculationService;
use App\Services\ActivityLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->can('view invoices'), 403);

        $query = Invoice::with(['client', 'order', 'payments', 'items'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('invoice_number', 'like', "%{$s}%")
                  ->orWhereHas('client', function ($cq) use ($s) {
                      $cq->where('name', 'like', "%{$s}%")
                         ->orWhere('client_code', 'like', "%{$s}%");
                  });
            });
        }

        $invoices = $query->paginate(15)->withQueryString();
        $statuses = InvoiceStatus::cases();

        return view('admin.invoices.index', compact('invoices', 'statuses'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->can('create invoices'), 403);

        $clients = Client::where('is_active', true)->orderBy('name')->get();
        $orders = Order::with('client')->latest()->get();
        return view('admin.invoices.create', compact('clients', 'orders'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->can('create invoices'), 403);

        $validated = $request->validate([
            'client_id'          => 'required|exists:clients,id',
            'order_id'           => 'nullable|exists:orders,id',
            'issue_date'         => 'nullable|date',
            'due_date'           => 'nullable|date',
            'status'             => 'nullable|in:draft,sent,issued',
            'discount_type'      => 'nullable|in:percentage,percent,fixed',
            'discount_value'     => 'nullable|numeric|min:0',
            'tax_rate'           => 'nullable|numeric|min:0|max:100',
            'notes'              => 'nullable|string',
            'terms'              => 'nullable|string',
            'items'              => 'required|array|min:1',
            'items.*.name'       => 'required|string|max:190',
            'items.*.description'=> 'nullable|string',
            'items.*.quantity'   => 'required|numeric|min:0.001',
            'items.*.unit'       => 'nullable|string|max:40',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Cross-column business rule: if order_id is provided, order.client_id must match invoice.client_id
        if (!empty($validated['order_id'])) {
            $linkedOrder = Order::findOrFail($validated['order_id']);
            if ((int) $linkedOrder->client_id !== (int) $validated['client_id']) {
                return back()->withErrors(['order_id' => 'Order yang dipilih harus milik Klien yang sama.'])->withInput();
            }
        }

        $invoice = DB::transaction(function () use ($request, $validated) {
            $subtotal = 0.00;
            $itemsPayload = [];

            foreach ($request->items as $idx => $item) {
                $qty = round((float) $item['quantity'], 3);
                $unitPrice = round((float) $item['unit_price'], 2);
                $lineSubtotal = round($qty * $unitPrice, 2);
                $subtotal = round($subtotal + $lineSubtotal, 2);

                $itemsPayload[] = [
                    'item_name_snapshot'   => $item['name'],
                    'description_snapshot' => $item['description'] ?? null,
                    'quantity'             => $qty,
                    'unit'                 => $item['unit'] ?? 'unit',
                    'unit_price'           => $unitPrice,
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

            $status = isset($validated['status'])
                ? (InvoiceStatus::tryFrom($validated['status']) ?? InvoiceStatus::Issued)
                : InvoiceStatus::Issued;

            $invoice = Invoice::create([
                'invoice_number'  => NumberingService::generate(NumberDocumentType::Invoice),
                'client_id'       => $validated['client_id'],
                'order_id'        => $validated['order_id'] ?? null,
                'created_by'      => Auth::id(),
                'status'          => $status,
                'issue_date'      => $validated['issue_date'] ?? now()->toDateString(),
                'due_date'        => $validated['due_date'] ?? now()->addDays(14)->toDateString(),
                'subtotal'        => $calc['subtotal'],
                'discount_type'   => $discountType,
                'discount_value'  => $validated['discount_value'] ?? 0,
                'discount_amount' => $calc['discount_amount'],
                'tax_enabled'     => $taxRate > 0,
                'tax_rate'        => $taxRate,
                'tax_amount'      => $calc['tax_amount'],
                'total'           => $calc['total'],
                'currency'        => 'IDR',
                'notes'           => $validated['notes'] ?? null,
                'terms'           => $validated['terms'] ?? null,
                'issued_at'       => $status === InvoiceStatus::Draft ? null : now(),
            ]);

            foreach ($itemsPayload as $it) {
                $invoice->items()->create($it);
            }

            ActivityLogger::log('invoice.created', "Invoice {$invoice->invoice_number} dibuat", $invoice);

            return $invoice;
        });

        return redirect()->route('admin.invoices.show', $invoice)->with('success', 'Invoice berhasil dibuat.');
    }

    public function show(Request $request, Invoice $invoice)
    {
        abort_unless($request->user()->can('view invoices'), 403);

        $invoice->load(['client', 'order', 'items', 'payments.recordedBy', 'payments.verifiedBy', 'createdBy']);
        return view('admin.invoices.show', compact('invoice'));
    }

    /**
     * Record payment for an invoice (Enforces Outstanding limit, Verified-only calculation, and DB Transaction)
     */
    public function recordPayment(Request $request, Invoice $invoice)
    {
        abort_unless($request->user()->can('record payments'), 403);

        $validated = $request->validate([
            'amount'           => 'required|numeric|min:0.01',
            'payment_date'     => 'required|date',
            'payment_method'   => 'nullable|string',
            'method'           => 'nullable|string',
            'reference_number' => 'nullable|string|max:190',
            'external_reference' => 'nullable|string|max:190',
            'bank_name'        => 'nullable|string|max:120',
            'notes'            => 'nullable|string',
            'status'           => 'nullable|in:pending,verified',
        ]);

        try {
            DB::transaction(function () use ($request, $invoice, $validated) {
                $lockedInvoice = Invoice::where('id', $invoice->id)->lockForUpdate()->firstOrFail();

                if ($lockedInvoice->status === InvoiceStatus::Cancelled) {
                    throw ValidationException::withMessages([
                        'invoice' => 'Invoice yang telah dibatalkan tidak dapat menerima pembayaran.',
                    ]);
                }

                $amount = round((float) $validated['amount'], 2);
                $outstanding = $lockedInvoice->amount_due;

                if ($amount > ($outstanding + 0.01)) {
                    throw ValidationException::withMessages([
                        'amount' => 'Nominal pembayaran (Rp ' . number_format($amount, 0, ',', '.') . ') tidak boleh melebihi sisa tagihan / outstanding (Rp ' . number_format($outstanding, 0, ',', '.') . ').',
                    ]);
                }

                $method = $validated['payment_method'] ?? $validated['method'] ?? 'bank_transfer';
                $ref = $validated['reference_number'] ?? $validated['external_reference'] ?? null;
                $notes = $validated['notes'] ?? null;
                if (!empty($validated['bank_name'])) {
                    $notes = trim("Bank: {$validated['bank_name']}" . ($notes ? " | {$notes}" : ''));
                }

                $requestedStatus = $validated['status'] ?? 'verified';
                $isVerified = ($requestedStatus === 'verified') && $request->user()->can('verify payments');

                $payment = Payment::create([
                    'invoice_id'         => $lockedInvoice->id,
                    'amount'             => $amount,
                    'payment_date'       => $validated['payment_date'],
                    'method'             => $method,
                    'external_reference' => $ref,
                    'notes'              => $notes,
                    'status'             => $isVerified ? PaymentStatus::Verified : PaymentStatus::Pending,
                    'recorded_by'        => Auth::id(),
                    'verified_by'        => $isVerified ? Auth::id() : null,
                    'verified_at'        => $isVerified ? now() : null,
                ]);

                $this->syncInvoiceStatusFromPayments($lockedInvoice);

                ActivityLogger::log(
                    'payment.recorded',
                    "Pembayaran Rp " . number_format($amount, 0, ',', '.') . " (" . ($isVerified ? 'Terverifikasi' : 'Menunggu Verifikasi') . ") dicatat untuk Invoice {$lockedInvoice->invoice_number}",
                    $payment
                );
            });
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->with('error', collect($e->errors())->flatten()->first());
        }

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    /**
     * Verify or Reject a pending payment
     */
    public function verifyPayment(Request $request, Invoice $invoice, Payment $payment)
    {
        $action = $request->input('action', 'verify');
        if ($action === 'reject') {
            abort_unless($request->user()->can('reject payments'), 403);
        } else {
            abort_unless($request->user()->can('verify payments'), 403);
        }

        abort_unless((int) $payment->invoice_id === (int) $invoice->id, 404);

        try {
            DB::transaction(function () use ($invoice, $payment, $action) {
                $lockedInvoice = Invoice::where('id', $invoice->id)->lockForUpdate()->firstOrFail();

                if ($action === 'reject') {
                    $payment->update([
                        'status' => PaymentStatus::Rejected,
                    ]);
                } else {
                    if ($payment->status !== PaymentStatus::Verified) {
                        $outstanding = $lockedInvoice->amount_due;
                        if ((float) $payment->amount > ($outstanding + 0.01)) {
                            throw ValidationException::withMessages([
                                'amount' => 'Pembayaran tidak dapat diverifikasi karena melebihi sisa tagihan (outstanding).',
                            ]);
                        }
                    }

                    $payment->update([
                        'status'      => PaymentStatus::Verified,
                        'verified_by' => Auth::id(),
                        'verified_at' => now(),
                    ]);
                }

                $this->syncInvoiceStatusFromPayments($lockedInvoice);

                ActivityLogger::log(
                    'payment.' . ($action === 'reject' ? 'rejected' : 'verified'),
                    "Status pembayaran Rp " . number_format((float) $payment->amount, 0, ',', '.') . " pada Invoice {$lockedInvoice->invoice_number} diperbarui",
                    $payment
                );
            });
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->with('error', collect($e->errors())->flatten()->first());
        }

        return back()->with('success', 'Status verifikasi pembayaran berhasil diperbarui.');
    }

    private function syncInvoiceStatusFromPayments(Invoice $invoice): void
    {
        $verifiedTotal = round((float) $invoice->payments()->where('status', 'verified')->sum('amount'), 2);
        $due = round(max(0, (float) $invoice->total - $verifiedTotal), 2);

        if ($due <= 0 && (float) $invoice->total > 0) {
            $invoice->update(['status' => InvoiceStatus::Paid]);
        } elseif ($verifiedTotal > 0) {
            $invoice->update(['status' => InvoiceStatus::Partial]);
        }
    }

    /**
     * Download or Preview Invoice as PDF
     */
    public function downloadPdf(Request $request, Invoice $invoice)
    {
        abort_unless($request->user()->can('view invoices'), 403);

        $invoice->load(['client', 'order', 'items', 'payments.recordedBy', 'payments.verifiedBy', 'createdBy']);
        $pdf = Pdf::setOptions([
            'isPhpEnabled' => true,
            'isRemoteEnabled' => false,
            'chroot' => public_path(),
            'defaultFont' => 'DejaVu Sans',
        ])->loadView('admin.invoices.pdf', compact('invoice'))->setPaper('a4', 'portrait');

        $filename = "Invoice-{$invoice->invoice_number}.pdf";

        if ($request->boolean('stream') || $request->boolean('preview')) {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }
}
