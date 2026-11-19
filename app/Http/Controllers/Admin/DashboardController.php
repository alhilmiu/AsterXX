<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Client;
use App\Models\Order;
use App\Models\Project;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $leadStats = Lead::selectRaw("COUNT(*) as total, COALESCE(SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END), 0) as new_count")->first();
        $totalLeads = (int) ($leadStats->total ?? 0);
        $newLeads = (int) ($leadStats->new_count ?? 0);

        $totalClients = Client::count();
        $activeProjects = Project::whereIn('status', ['active', 'in_progress'])->count();

        $invoiceStats = Invoice::selectRaw("
            COALESCE(SUM(CASE WHEN status = 'paid' THEN total ELSE 0 END), 0) as paid_total,
            COALESCE(SUM(CASE WHEN status IN ('issued', 'partial', 'overdue') THEN total ELSE 0 END), 0) as pending_total
        ")->first();
        $totalRevenue = (float) ($invoiceStats->paid_total ?? 0);
        $pendingInvoiceTotal = (float) ($invoiceStats->pending_total ?? 0);

        // Pending revenue is total unpaid invoices minus verified payments already made
        $partialPayments = (float) Payment::join('invoices', 'payments.invoice_id', '=', 'invoices.id')
            ->where('payments.status', 'verified')
            ->whereIn('invoices.status', ['issued', 'partial', 'overdue'])
            ->sum('payments.amount');
        $pendingRevenue = max(0, $pendingInvoiceTotal - $partialPayments);

        $totalExpenses = (float) Expense::where('status', 'approved')->sum('amount');

        $overdueInvoices = Invoice::select('id', 'client_id', 'invoice_number', 'total', 'due_date', 'status')
            ->with('client:id,name')
            ->withSum(['payments as verified_payments_sum' => fn ($q) => $q->where('status', 'verified')], 'amount')
            ->where(function ($query) {
                $query->where('status', 'overdue')
                    ->orWhere(function ($q) {
                        $q->whereIn('status', ['issued', 'partial'])
                            ->where('due_date', '<', now());
                    });
            })
            ->latest('due_date')
            ->take(5)
            ->get();

        $recentLeads = Lead::select('id', 'name', 'service_interest_id', 'status', 'created_at')
            ->with('serviceInterest:id,name')
            ->latest()
            ->take(5)
            ->get();

        $recentActivities = ActivityLog::with('user:id,name')
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalLeads',
            'newLeads',
            'totalClients',
            'activeProjects',
            'totalRevenue',
            'pendingRevenue',
            'totalExpenses',
            'overdueInvoices',
            'recentLeads',
            'recentActivities'
        ));
    }
}
