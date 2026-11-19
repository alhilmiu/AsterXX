<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ClientContact;
use App\Enums\ClientType;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->can('view clients'), 403);

        $query = Client::with('contacts')->latest();

        if ($request->filled('type')) {
            $query->where('client_type', $request->type);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('client_code', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        $clients = $query->paginate(15)->withQueryString();
        $types = ClientType::cases();

        return view('admin.clients.index', compact('clients', 'types'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->can('create clients'), 403);

        $types = ClientType::cases();
        return view('admin.clients.create', compact('types'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->can('create clients'), 403);

        $validated = $request->validate([
            'client_type' => 'required|string',
            'name' => 'required|string|max:190',
            'email' => 'nullable|email|max:190',
            'phone' => 'nullable|string|max:40',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $clientCode = 'CLT-' . now()->format('Ym') . '-' . str_pad((string) (Client::withTrashed()->count() + 1), 4, '0', STR_PAD_LEFT);

        $client = Client::create([
            'client_code' => $clientCode,
            'client_type' => $validated['client_type'],
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'is_active' => true,
        ]);

        ClientContact::create([
            'client_id' => $client->id,
            'name' => $client->name,
            'email' => $client->email,
            'phone' => $client->phone,
            'position' => 'Primary Contact',
            'is_primary' => true,
        ]);

        ActivityLogger::log('client.created', "Klien {$client->name} ({$client->client_code}) dibuat secara manual", $client);

        return redirect()->route('admin.clients.show', $client)->with('success', 'Klien berhasil ditambahkan.');
    }

    public function show(Request $request, Client $client)
    {
        abort_unless($request->user()->can('view clients'), 403);

        $client->load(['contacts', 'quotations', 'orders', 'invoices', 'lead']);
        return view('admin.clients.show', compact('client'));
    }

    public function edit(Request $request, Client $client)
    {
        abort_unless($request->user()->can('edit clients'), 403);

        $types = ClientType::cases();
        return view('admin.clients.edit', compact('client', 'types'));
    }

    public function update(Request $request, Client $client)
    {
        abort_unless($request->user()->can('edit clients'), 403);

        $validated = $request->validate([
            'client_type' => 'required|string',
            'name' => 'required|string|max:190',
            'email' => 'nullable|email|max:190',
            'phone' => 'nullable|string|max:40',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $old = $client->toArray();
        $client->update([
            'client_type' => $validated['client_type'],
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $client->is_active,
        ]);

        ActivityLogger::log('client.updated', "Data klien {$client->name} diperbarui", $client, $old, $client->toArray());

        return redirect()->route('admin.clients.show', $client)->with('success', 'Data klien berhasil diperbarui.');
    }
}
