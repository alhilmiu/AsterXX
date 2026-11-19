<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Client;
use App\Models\Project;
use App\Models\ProjectUpdate;
use App\Models\Invoice;
use App\Models\User;
use App\Enums\OrderStatus;
use App\Enums\ProjectStatus;
use App\Enums\ProjectProgressMode;
use App\Enums\ProjectUpdateType;
use App\Enums\InvoiceStatus;
use App\Enums\NumberDocumentType;
use App\Services\NumberingService;
use App\Services\CalculationService;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->can('view orders'), 403);

        $query = Order::with(['client', 'createdBy', 'quotation', 'items'])->withCount(['projects', 'invoices'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('order_number', 'like', "%{$s}%")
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

        $orders = $query->paginate(15)->withQueryString();
        $statuses = OrderStatus::cases();

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($request->user()->can('view orders'), 403);

        $order->load(['client', 'createdBy', 'quotation', 'items', 'projects.projectManager', 'invoices.payments', 'expenses']);
        $users = User::where('is_active', true)->orderBy('name')->get();

        return view('admin.orders.show', compact('order', 'users'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        abort_unless($request->user()->can('edit orders') || $request->user()->can('cancel orders'), 403);

        $request->validate(['status' => 'required|string']);

        $status = OrderStatus::from($request->status);
        if ($status === OrderStatus::Cancelled && !$request->user()->can('cancel orders')) {
            abort(403);
        }

        $updateData = ['status' => $status];

        if ($status === OrderStatus::Confirmed && !$order->confirmed_at) {
            $updateData['confirmed_at'] = now();
        } elseif ($status === OrderStatus::Completed && !$order->completed_at) {
            $updateData['completed_at'] = now();
        } elseif ($status === OrderStatus::Cancelled && !$order->cancelled_at) {
            $updateData['cancelled_at'] = now();
        }

        $order->update($updateData);

        ActivityLogger::log('order.status_changed', "Status Order {$order->order_number} diubah menjadi {$status->label()}", $order);

        return back()->with('success', 'Status order berhasil diperbarui.');
    }

    /**
     * Create Project from Order (One Order can generate multiple Projects)
     */
    public function createProject(Request $request, Order $order)
    {
        abort_unless($request->user()->can('create projects'), 403);

        $validated = $request->validate([
            'name'               => 'required|string|max:190',
            'project_manager_id' => 'nullable|exists:users,id',
            'start_date'         => 'nullable|date',
            'due_date'           => 'nullable|date',
            'deadline'           => 'nullable|date',
            'description'        => 'nullable|string',
            'status'             => 'nullable|string',
        ]);

        $project = DB::transaction(function () use ($order, $validated) {
            $status = isset($validated['status'])
                ? (ProjectStatus::tryFrom($validated['status']) ?? ProjectStatus::Planning)
                : ProjectStatus::Planning;

            $project = Project::create([
                'project_code'       => NumberingService::generate(NumberDocumentType::Project),
                'order_id'           => $order->id,
                'project_manager_id' => $validated['project_manager_id'] ?? Auth::id(),
                'name'               => $validated['name'],
                'description'        => $validated['description'] ?? null,
                'status'             => $status,
                'progress'           => 0.00,
                'progress_mode'      => ProjectProgressMode::Automatic,
                'start_date'         => $validated['start_date'] ?? now()->toDateString(),
                'deadline'           => $validated['deadline'] ?? $validated['due_date'] ?? now()->addDays(30)->toDateString(),
            ]);

            ProjectUpdate::create([
                'project_id'   => $project->id,
                'user_id'      => Auth::id(),
                'update_type'  => ProjectUpdateType::System,
                'old_status'   => null,
                'new_status'   => $status->value,
                'old_progress' => 0,
                'new_progress' => 0,
                'title'        => 'Proyek Dibuat',
                'description'  => "Proyek {$project->project_code} dibuat dari Order {$order->order_number}",
            ]);

            if ($order->status === OrderStatus::Confirmed || $order->status === OrderStatus::Pending) {
                $order->update(['status' => OrderStatus::InProgress]);
            }

            ActivityLogger::log(
                'project.created',
                "Proyek {$project->project_code} ({$project->name}) dibuat dari Order {$order->order_number}",
                $project
            );

            return $project;
        });

        return redirect()->route('admin.projects.show', $project)->with('success', "Proyek {$project->project_code} berhasil dibuat untuk order ini.");
    }

    /**
     * Create Invoice from Order (Supports Full 100%, DP / Percentage, or Custom / Pelunasan Amount)
     */
    public function createInvoice(Request $request, Order $order)
    {
        abort_unless($request->user()->can('create invoices'), 403);

        $validated = $request->validate([
            'billing_type' => 'nullable|in:full,dp_percent,custom_amount',
            'percentage'   => 'nullable|numeric|min:1|max:100',
            'amount'       => 'nullable|numeric|min:0.01',
            'subject'      => 'nullable|string|max:190',
            'due_date'     => 'nullable|date',
            'status'       => 'nullable|in:draft,sent,issued',
            'notes'        => 'nullable|string',
            'terms'        => 'nullable|string',
        ]);

        $invoice = DB::transaction(function () use ($request, $order, $validated) {
            $order->load('items');
            $billingType = $validated['billing_type'] ?? 'full';
            if ($request->filled('amount') && $billingType === 'full') {
                $billingType = 'custom_amount';
            } elseif ($request->filled('percentage') && $billingType === 'full') {
                $billingType = 'dp_percent';
            }

            $invoiceStatus = isset($validated['status'])
                ? (InvoiceStatus::tryFrom($validated['status']) ?? InvoiceStatus::Issued)
                : InvoiceStatus::Issued;

            $issueDate = now()->toDateString();
            $dueDate = $validated['due_date'] ?? now()->addDays(14)->toDateString();
            $issuedAt = ($invoiceStatus === InvoiceStatus::Draft) ? null : now();

            if ($billingType === 'dp_percent' || $billingType === 'custom_amount') {
                $customAmount = $billingType === 'dp_percent'
                    ? round(((float) $order->total * (float) ($validated['percentage'] ?? 50)) / 100, 2)
                    : round((float) $validated['amount'], 2);

                $label = $validated['subject'] ?: (
                    $billingType === 'dp_percent'
                        ? "Pembayaran Termin / DP ({$validated['percentage']}%) — Order {$order->order_number}"
                        : "Tagihan Pembayaran — Order {$order->order_number}"
                );

                $invoice = Invoice::create([
                    'invoice_number'  => NumberingService::generate(NumberDocumentType::Invoice),
                    'client_id'       => $order->client_id,
                    'order_id'        => $order->id,
                    'created_by'      => Auth::id(),
                    'status'          => $invoiceStatus,
                    'issue_date'      => $issueDate,
                    'due_date'        => $dueDate,
                    'subtotal'        => $customAmount,
                    'discount_type'   => null,
                    'discount_value'  => 0,
                    'discount_amount' => 0,
                    'tax_enabled'     => false,
                    'tax_rate'        => 0,
                    'tax_amount'      => 0,
                    'total'           => $customAmount,
                    'currency'        => $order->currency ?? 'IDR',
                    'notes'           => $validated['notes'] ?? $order->notes,
                    'terms'           => $validated['terms'] ?? null,
                    'issued_at'       => $issuedAt,
                ]);

                $invoice->items()->create([
                    'order_item_id'        => $order->items->first()?->id,
                    'item_name_snapshot'   => $label,
                    'description_snapshot' => "Referensi Order #{$order->order_number}",
                    'quantity'             => 1,
                    'unit'                 => 'paket',
                    'unit_price'           => $customAmount,
                    'discount_type'        => null,
                    'discount_value'       => 0,
                    'discount_amount'      => 0,
                    'tax_rate'             => 0,
                    'tax_amount'           => 0,
                    'line_subtotal'        => $customAmount,
                    'line_total'           => $customAmount,
                    'sort_order'           => 1,
                ]);
            } else {
                // Full Invoice copying all Order Items as snapshots
                $invoice = Invoice::create([
                    'invoice_number'  => NumberingService::generate(NumberDocumentType::Invoice),
                    'client_id'       => $order->client_id,
                    'order_id'        => $order->id,
                    'created_by'      => Auth::id(),
                    'status'          => $invoiceStatus,
                    'issue_date'      => $issueDate,
                    'due_date'        => $dueDate,
                    'subtotal'        => $order->subtotal,
                    'discount_type'   => $order->discount_type,
                    'discount_value'  => $order->discount_value ?? 0,
                    'discount_amount' => $order->discount_amount ?? 0,
                    'tax_enabled'     => (bool) $order->tax_enabled,
                    'tax_rate'        => $order->tax_rate ?? 0,
                    'tax_amount'      => $order->tax_amount ?? 0,
                    'total'           => $order->total,
                    'currency'        => $order->currency ?? 'IDR',
                    'notes'           => $validated['notes'] ?? $order->notes,
                    'terms'           => $validated['terms'] ?? null,
                    'issued_at'       => $issuedAt,
                ]);

                foreach ($order->items as $item) {
                    $invoice->items()->create([
                        'order_item_id'        => $item->id,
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
                        'sort_order'           => $item->sort_order ?? 1,
                    ]);
                }
            }

            ActivityLogger::log(
                'invoice.created',
                "Invoice {$invoice->invoice_number} (Rp " . number_format((float) $invoice->total, 0, ',', '.') . ") dibuat untuk Order {$order->order_number}",
                $invoice
            );

            return $invoice;
        });

        return redirect()->route('admin.invoices.show', $invoice)->with('success', "Invoice {$invoice->invoice_number} berhasil diterbitkan!");
    }
}
