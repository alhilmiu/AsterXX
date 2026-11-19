<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Order;
use App\Models\Project;
use App\Models\Media;
use App\Models\ActivityLog;
use App\Enums\ExpenseStatus;
use App\Enums\NumberDocumentType;
use App\Services\NumberingService;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->can('view expenses'), 403);

        $query = Expense::with(['category', 'order', 'project', 'recordedBy', 'approvedBy', 'proofMedia']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('expense_number', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->filled('order_id')) {
            $query->where('order_id', $request->order_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('expense_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('expense_date', '<=', $request->date_to);
        }

        // Summary totals based on current filter
        $filteredTotal = (clone $query)->sum('amount');
        $approvedTotal = (clone $query)->where('status', ExpenseStatus::Approved->value)->sum('amount');
        $pendingTotal  = (clone $query)->where('status', ExpenseStatus::Pending->value)->sum('amount');

        // Category breakdown for Expense Report (approved expenses within current date filter)
        $reportQuery = Expense::query()->where('status', ExpenseStatus::Approved->value);
        if ($request->filled('date_from')) {
            $reportQuery->whereDate('expense_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $reportQuery->whereDate('expense_date', '<=', $request->date_to);
        }
        $categoryReport = $reportQuery
            ->select('expense_category_id', DB::raw('COUNT(*) as total_count'), DB::raw('SUM(amount) as total_amount'))
            ->groupBy('expense_category_id')
            ->with('category')
            ->get();

        $expenses = $query->orderByDesc('expense_date')->orderByDesc('id')->paginate(15)->withQueryString();
        $categories = ExpenseCategory::orderBy('name')->get();
        $projects = Project::orderBy('name')->get();
        $orders = Order::latest()->take(50)->get();
        $statuses = ExpenseStatus::cases();

        return view('admin.expenses.index', compact(
            'expenses',
            'categories',
            'projects',
            'orders',
            'statuses',
            'filteredTotal',
            'approvedTotal',
            'pendingTotal',
            'categoryReport'
        ));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->can('create expenses'), 403);

        $categories = ExpenseCategory::where('is_active', true)->orderBy('name')->get();
        $orders = Order::with('client')->latest()->get();
        $projects = Project::orderBy('name')->get();
        $statuses = ExpenseStatus::cases();

        return view('admin.expenses.create', compact('categories', 'orders', 'projects', 'statuses'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->can('create expenses'), 403);

        $validated = $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'expense_date'        => 'required|date',
            'description'         => 'required|string|max:2000',
            'amount'              => 'required|numeric|min:0.01|max:999999999999.99',
            'order_id'            => 'nullable|exists:orders,id',
            'project_id'          => 'nullable|exists:projects,id',
            'status'              => 'required|in:pending,approved,rejected,voided',
            'proof_file'          => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ]);

        $expense = DB::transaction(function () use ($request, $validated) {
            $proofMediaId = null;
            if ($request->hasFile('proof_file')) {
                $media = Media::uploadFile($request->file('proof_file'), 'expenses', 'expense_proof', 'Bukti Pengeluaran');
                $proofMediaId = $media->id;
            }

            $status = $validated['status'];
            // Only users with 'approve expenses' can directly set status to approved
            if ($status === ExpenseStatus::Approved->value && !$request->user()->can('approve expenses')) {
                $status = ExpenseStatus::Pending->value;
            }

            $expense = Expense::create([
                'expense_number'      => NumberingService::generate(NumberDocumentType::Expense),
                'expense_category_id' => $validated['expense_category_id'],
                'order_id'            => $validated['order_id'] ?? null,
                'project_id'          => $validated['project_id'] ?? null,
                'description'         => $validated['description'],
                'amount'              => $validated['amount'],
                'expense_date'        => $validated['expense_date'],
                'status'              => $status,
                'proof_media_id'      => $proofMediaId,
                'recorded_by'         => Auth::id(),
                'approved_by'         => $status === ExpenseStatus::Approved->value ? Auth::id() : null,
                'approved_at'         => $status === ExpenseStatus::Approved->value ? now() : null,
            ]);

            ActivityLogger::log(
                'expense.created',
                "Pengeluaran {$expense->expense_number} senilai Rp " . number_format((float) $expense->amount, 0, ',', '.') . " dicatat",
                $expense,
                null,
                $expense->toArray()
            );

            return $expense;
        });

        return redirect()->route('admin.expenses.show', $expense)->with('success', "Pengeluaran {$expense->expense_number} berhasil disimpan.");
    }

    public function show(Request $request, Expense $expense)
    {
        abort_unless($request->user()->can('view expenses'), 403);

        $expense->load(['category', 'order.client', 'project', 'recordedBy', 'approvedBy', 'proofMedia']);
        $activities = ActivityLog::with('user')
            ->where('subject_type', $expense->getMorphClass())
            ->where('subject_id', $expense->id)
            ->latest('created_at')
            ->get();

        $statuses = ExpenseStatus::cases();

        return view('admin.expenses.show', compact('expense', 'activities', 'statuses'));
    }

    public function edit(Request $request, Expense $expense)
    {
        abort_unless($request->user()->can('edit expenses'), 403);

        $categories = ExpenseCategory::where('is_active', true)->orWhere('id', $expense->expense_category_id)->orderBy('name')->get();
        $orders = Order::with('client')->latest()->get();
        $projects = Project::orderBy('name')->get();
        $statuses = ExpenseStatus::cases();

        return view('admin.expenses.edit', compact('expense', 'categories', 'orders', 'projects', 'statuses'));
    }

    public function update(Request $request, Expense $expense)
    {
        abort_unless($request->user()->can('edit expenses'), 403);

        $validated = $request->validate([
            'expense_category_id' => 'required|exists:expense_categories,id',
            'expense_date'        => 'required|date',
            'description'         => 'required|string|max:2000',
            'amount'              => 'required|numeric|min:0.01|max:999999999999.99',
            'order_id'            => 'nullable|exists:orders,id',
            'project_id'          => 'nullable|exists:projects,id',
            'status'              => 'required|in:pending,approved,rejected,voided',
            'proof_file'          => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ]);

        DB::transaction(function () use ($request, $expense, $validated) {
            $old = $expense->toArray();

            $proofMediaId = $expense->proof_media_id;
            if ($request->hasFile('proof_file')) {
                $media = Media::uploadFile($request->file('proof_file'), 'expenses', 'expense_proof', 'Bukti Pengeluaran ' . $expense->expense_number, $expense);
                $proofMediaId = $media->id;
            }

            $newStatus = $validated['status'];
            if ($newStatus === ExpenseStatus::Approved->value && !$request->user()->can('approve expenses')) {
                $newStatus = $expense->status->value;
            }

            $approvedBy = $expense->approved_by;
            $approvedAt = $expense->approved_at;
            if ($newStatus === ExpenseStatus::Approved->value && $expense->status !== ExpenseStatus::Approved) {
                $approvedBy = Auth::id();
                $approvedAt = now();
            }

            $expense->update([
                'expense_category_id' => $validated['expense_category_id'],
                'order_id'            => $validated['order_id'] ?? null,
                'project_id'          => $validated['project_id'] ?? null,
                'description'         => $validated['description'],
                'amount'              => $validated['amount'],
                'expense_date'        => $validated['expense_date'],
                'status'              => $newStatus,
                'proof_media_id'      => $proofMediaId,
                'approved_by'         => $approvedBy,
                'approved_at'         => $approvedAt,
            ]);

            ActivityLogger::log(
                'expense.updated',
                "Pengeluaran {$expense->expense_number} diperbarui (Status: {$newStatus})",
                $expense,
                $old,
                $expense->fresh()->toArray()
            );
        });

        return redirect()->route('admin.expenses.show', $expense)->with('success', 'Data pengeluaran berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Expense $expense)
    {
        abort_unless($request->user()->can('approve expenses'), 403);

        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected,voided',
        ]);

        $old = $expense->toArray();
        $newStatus = $validated['status'];

        $expense->update([
            'status'      => $newStatus,
            'approved_by' => $newStatus === ExpenseStatus::Approved->value ? Auth::id() : $expense->approved_by,
            'approved_at' => $newStatus === ExpenseStatus::Approved->value ? now() : $expense->approved_at,
        ]);

        ActivityLogger::log(
            'expense.status_changed',
            "Status pengeluaran {$expense->expense_number} diubah menjadi {$newStatus}",
            $expense,
            $old,
            $expense->fresh()->toArray()
        );

        return back()->with('success', 'Status pengeluaran berhasil diperbarui.');
    }

    /**
     * Financial records are never hard-deleted per PRD section 10 & Database Dictionary section 2.1.
     * Deleting voids/cancels the expense and records an audit trail.
     */
    public function destroy(Request $request, Expense $expense)
    {
        abort_unless($request->user()->can('delete expenses'), 403);

        $old = $expense->toArray();
        $expense->update([
            'status' => ExpenseStatus::Voided,
        ]);

        ActivityLogger::log(
            'expense.voided',
            "Pengeluaran {$expense->expense_number} dibatalkan (voided) untuk menjaga histori audit keuangan",
            $expense,
            $old,
            $expense->fresh()->toArray()
        );

        return redirect()->route('admin.expenses.index')->with('success', "Pengeluaran {$expense->expense_number} telah dibatalkan (Voided) dan dicatat pada log audit.");
    }

    public function storeCategory(Request $request)
    {
        abort_unless($request->user()->can('create expenses'), 403);

        $validated = $request->validate([
            'name'        => 'required|string|max:150|unique:expense_categories,name',
            'description' => 'nullable|string|max:500',
        ]);

        $category = ExpenseCategory::create([
            'name'        => $validated['name'],
            'slug'        => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'is_active'   => true,
        ]);

        ActivityLogger::log('expense_category.created', "Kategori pengeluaran '{$category->name}' ditambahkan", $category);

        return back()->with('success', "Kategori pengeluaran '{$category->name}' berhasil ditambahkan.");
    }
}
