<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Service;
use App\Models\User;
use App\Models\Client;
use App\Models\ClientContact;
use App\Enums\LeadStatus;
use App\Enums\LeadSource;
use App\Enums\ClientType;
use App\Enums\NumberDocumentType;
use App\Services\NumberingService;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->can('view leads'), 403);

        $query = Lead::with(['serviceInterest', 'assignedUser'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('company_name', 'like', "%{$s}%")
                  ->orWhere('lead_number', 'like', "%{$s}%");
            });
        }

        $leads = $query->paginate(15)->withQueryString();
        $statuses = LeadStatus::cases();

        return view('admin.leads.index', compact('leads', 'statuses'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->can('create leads'), 403);

        $services = Service::published()->get();
        $users = User::where('is_active', true)->get();
        $sources = LeadSource::cases();
        $statuses = LeadStatus::cases();

        return view('admin.leads.create', compact('services', 'users', 'sources', 'statuses'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->can('create leads'), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'nullable|email|max:190',
            'phone' => 'required|string|max:40',
            'company' => 'nullable|string|max:190',
            'company_name' => 'nullable|string|max:190',
            'service_interest_id' => 'nullable|exists:services,id',
            'budget_range' => 'nullable|string|max:100',
            'budget_label' => 'nullable|string|max:100',
            'message' => 'nullable|string',
            'source' => 'required|string',
            'status' => 'required|string',
            'assigned_to' => 'nullable|exists:users,id',
            'follow_up_at' => 'nullable|date',
        ]);

        $lead = Lead::create([
            'lead_number' => NumberingService::generate(NumberDocumentType::Lead),
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'],
            'company_name' => $validated['company_name'] ?? $validated['company'] ?? null,
            'service_interest_id' => $validated['service_interest_id'] ?? null,
            'budget_label' => $validated['budget_label'] ?? $validated['budget_range'] ?? null,
            'message' => $validated['message'] ?? '-',
            'source' => $validated['source'],
            'status' => $validated['status'],
            'assigned_to' => $validated['assigned_to'] ?? null,
            'follow_up_at' => $validated['follow_up_at'] ?? null,
        ]);

        ActivityLogger::log('lead.created', "Lead {$lead->lead_number} ({$lead->name}) dibuat", $lead);

        return redirect()->route('admin.leads.show', $lead)->with('success', 'Lead berhasil didaftarkan.');
    }

    public function show(Request $request, Lead $lead)
    {
        abort_unless($request->user()->can('view leads'), 403);

        $lead->load(['serviceInterest', 'assignedUser', 'activities.user', 'client']);
        return view('admin.leads.show', compact('lead'));
    }

    public function edit(Request $request, Lead $lead)
    {
        abort_unless($request->user()->can('edit leads'), 403);

        $services = Service::published()->get();
        $users = User::where('is_active', true)->get();
        $sources = LeadSource::cases();
        $statuses = LeadStatus::cases();

        return view('admin.leads.edit', compact('lead', 'services', 'users', 'sources', 'statuses'));
    }

    public function update(Request $request, Lead $lead)
    {
        abort_unless($request->user()->can('edit leads'), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'nullable|email|max:190',
            'phone' => 'required|string|max:40',
            'company' => 'nullable|string|max:190',
            'company_name' => 'nullable|string|max:190',
            'service_interest_id' => 'nullable|exists:services,id',
            'budget_range' => 'nullable|string|max:100',
            'budget_label' => 'nullable|string|max:100',
            'message' => 'nullable|string',
            'source' => 'required|string',
            'status' => 'required|string',
            'assigned_to' => 'nullable|exists:users,id',
            'follow_up_at' => 'nullable|date',
        ]);

        $old = $lead->toArray();
        $lead->update([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'],
            'company_name' => $validated['company_name'] ?? $validated['company'] ?? $lead->company_name,
            'service_interest_id' => $validated['service_interest_id'] ?? null,
            'budget_label' => $validated['budget_label'] ?? $validated['budget_range'] ?? $lead->budget_label,
            'message' => $validated['message'] ?? $lead->message,
            'source' => $validated['source'],
            'status' => $validated['status'],
            'assigned_to' => $validated['assigned_to'] ?? null,
            'follow_up_at' => $validated['follow_up_at'] ?? $lead->follow_up_at,
        ]);

        ActivityLogger::log('lead.updated', "Lead {$lead->lead_number} diperbarui", $lead, $old, $lead->toArray());

        return redirect()->route('admin.leads.show', $lead)->with('success', 'Data lead berhasil diperbarui.');
    }

    /**
     * Convert Lead to Client atomically
     */
    public function convert(Request $request, Lead $lead)
    {
        abort_unless($request->user()->can('convert leads'), 403);

        if ($lead->client) {
            return back()->with('error', 'Lead ini sudah dikonversi menjadi klien sebelumnya.');
        }

        DB::transaction(function () use ($lead) {
            $clientCode = 'CLT-' . now()->format('Ym') . '-' . str_pad((string) (Client::withTrashed()->count() + 1), 4, '0', STR_PAD_LEFT);

            $client = Client::create([
                'client_code' => $clientCode,
                'converted_from_lead_id' => $lead->id,
                'client_type' => $lead->company_name ? ClientType::Company : ClientType::Individual,
                'name' => $lead->company_name ?: $lead->name,
                'email' => $lead->email,
                'phone' => $lead->phone,
                'notes' => $lead->message,
                'is_active' => true,
            ]);

            ClientContact::create([
                'client_id' => $client->id,
                'name' => $lead->name,
                'email' => $lead->email,
                'phone' => $lead->phone,
                'position' => 'Primary Contact',
                'is_primary' => true,
            ]);

            $lead->update([
                'status' => LeadStatus::Won,
                'converted_at' => now(),
            ]);

            ActivityLogger::log('lead.converted', "Lead {$lead->lead_number} berhasil dikonversi menjadi Client {$client->name}", $client);
        });

        return redirect()->route('admin.clients.index')->with('success', 'Lead berhasil dikonversi menjadi Klien resmi!');
    }
}
