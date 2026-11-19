<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Enums\ContentStatus;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->can('view faqs'), 403);

        $query = Faq::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('question', 'like', "%{$s}%")
                  ->orWhere('answer', 'like', "%{$s}%")
                  ->orWhere('category', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $faqs = $query->orderBy('sort_order')->latest('id')->paginate(15)->withQueryString();
        $statuses = ContentStatus::cases();
        $categories = Faq::whereNotNull('category')->distinct()->pluck('category');

        return view('admin.faqs.index', compact('faqs', 'statuses', 'categories'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->can('create faqs'), 403);

        $statuses = ContentStatus::cases();
        return view('admin.faqs.create', compact('statuses'));
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->can('create faqs'), 403);

        $validated = $request->validate([
            'question'   => 'required|string|max:300',
            'answer'     => 'required|string',
            'category'   => 'nullable|string|max:100',
            'status'     => 'required|in:draft,published',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $faq = Faq::create([
            'question'   => $validated['question'],
            'answer'     => $validated['answer'],
            'category'   => $validated['category'] ?? 'Umum',
            'status'     => $validated['status'],
            'sort_order' => $validated['sort_order'] ?? (Faq::count() + 1),
        ]);

        ActivityLogger::log('faq.created', "FAQ '{$faq->question}' ditambahkan", $faq, null, $faq->toArray());

        return redirect()->route('admin.faqs.index')->with('success', 'Pertanyaan FAQ berhasil ditambahkan.');
    }

    public function show(Request $request, Faq $faq)
    {
        return redirect()->route('admin.faqs.edit', $faq);
    }

    public function edit(Request $request, Faq $faq)
    {
        abort_unless($request->user()->can('edit faqs'), 403);

        $statuses = ContentStatus::cases();
        return view('admin.faqs.edit', compact('faq', 'statuses'));
    }

    public function update(Request $request, Faq $faq)
    {
        abort_unless($request->user()->can('edit faqs'), 403);

        $validated = $request->validate([
            'question'   => 'required|string|max:300',
            'answer'     => 'required|string',
            'category'   => 'nullable|string|max:100',
            'status'     => 'required|in:draft,published',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $old = $faq->toArray();

        $faq->update([
            'question'   => $validated['question'],
            'answer'     => $validated['answer'],
            'category'   => $validated['category'] ?? 'Umum',
            'status'     => $validated['status'],
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        ActivityLogger::log('faq.updated', "FAQ '{$faq->question}' diperbarui", $faq, $old, $faq->fresh()->toArray());

        return redirect()->route('admin.faqs.index')->with('success', 'Pertanyaan FAQ berhasil diperbarui.');
    }

    public function destroy(Request $request, Faq $faq)
    {
        abort_unless($request->user()->can('delete faqs'), 403);

        $q = $faq->question;
        ActivityLogger::log('faq.deleted', "FAQ '{$q}' diarsipkan", $faq, $faq->toArray());
        $faq->delete();

        return redirect()->route('admin.faqs.index')->with('success', 'Pertanyaan FAQ berhasil diarsipkan.');
    }
}
