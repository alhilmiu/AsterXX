<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Enums\PaymentStatus;
use App\Enums\PaymentMethod;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->can('view payments'), 403);

        $query = Payment::with(['invoice.client', 'recordedBy', 'verifiedBy', 'proofMedia']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('external_reference', 'like', "%{$s}%")
                  ->orWhere('notes', 'like', "%{$s}%")
                  ->orWhereHas('invoice', function ($iq) use ($s) {
                      $iq->where('invoice_number', 'like', "%{$s}%")
                         ->orWhereHas('client', function ($cq) use ($s) {
                             $cq->where('name', 'like', "%{$s}%");
                         });
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('method')) {
            $query->where('method', $request->method);
        }

        $totalVerified = (clone $query)->where('status', PaymentStatus::Verified->value)->sum('amount');
        $payments = $query->orderByDesc('payment_date')->orderByDesc('id')->paginate(15)->withQueryString();
        $statuses = PaymentStatus::cases();
        $methods = PaymentMethod::cases();

        return view('admin.payments.index', compact('payments', 'statuses', 'methods', 'totalVerified'));
    }
}
