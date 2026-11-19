@extends('layouts.admin')

@section('title', 'Manajemen Blog & Artikel')
@section('header', 'Blog Posts, Kategori & Tags')

@section('content')
<div class="space-y-8" x-data="{ tab: 'posts' }">
    <!-- Header & Tabs -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="text-xs text-slate-400 mb-1 flex items-center gap-1.5">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Dashboard</a>
                <span>/</span>
                <span class="text-blue-400 font-medium">Blog Posts</span>
            </nav>
            <p class="text-sm text-slate-400">Kelola artikel edukasi, berita teknologi, kategori blog, dan tags SEO.</p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <button type="button" @click="tab = 'posts'" :class="tab === 'posts' ? 'bg-slate-800 text-white border-blue-500/40' : 'bg-slate-950 text-slate-400 border-slate-800'" class="px-3.5 py-2 rounded-xl border text-xs font-semibold transition-colors">
                Daftar Artikel
            </button>
            <button type="button" @click="tab = 'taxonomy'" :class="tab === 'taxonomy' ? 'bg-slate-800 text-white border-blue-500/40' : 'bg-slate-950 text-slate-400 border-slate-800'" class="px-3.5 py-2 rounded-xl border text-xs font-semibold transition-colors">
                Kategori &amp; Tags ({{ $categories->count() }} / {{ $tags->count() }})
            </button>
            @can('create posts')
                <a href="{{ route('admin.posts.create') }}" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium shadow-lg shadow-blue-500/20 flex items-center gap-1.5">
                    + Tulis Artikel
                </a>
            @endcan
        </div>
    </div>

    <!-- TAB 1: POSTS LIST -->
    <div x-show="tab === 'posts'" class="space-y-5">
        <form method="GET" action="{{ route('admin.posts.index') }}" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul artikel atau slug..."
                   class="px-4 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white placeholder-slate-500 w-full sm:w-72">
            <select name="category_id" class="px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="status" class="px-3 py-2 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white">
                <option value="">Semua Status</option>
                @foreach($statuses as $st)
                    <option value="{{ $st->value }}" {{ request('status') === $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-sm font-medium">Filter</button>
        </form>

        <div class="bg-slate-950 border border-slate-800 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-900/60 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="px-6 py-4">Artikel &amp; Slug</th>
                            <th class="px-6 py-4">Kategori &amp; Tags</th>
                            <th class="px-6 py-4">Penulis</th>
                            <th class="px-6 py-4">Tanggal Terbit</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($posts as $post)
                            <tr class="hover:bg-slate-900/40 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($post->featuredMedia)
                                            <img src="{{ $post->featuredMedia->url }}" alt="" class="w-12 h-9 rounded-lg object-cover border border-slate-800 shrink-0">
                                        @else
                                            <div class="w-12 h-9 rounded-lg bg-slate-900 border border-slate-800 flex items-center justify-center text-xs text-blue-400 font-bold shrink-0">
                                                BLOG
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-semibold text-white">{{ $post->title }}</p>
                                            <p class="text-xs font-mono text-blue-400">/blog/{{ $post->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <span class="px-2 py-0.5 rounded bg-blue-500/10 text-blue-400 font-medium">
                                        {{ $post->category->name ?? 'Tanpa Kategori' }}
                                    </span>
                                    @if($post->tags->isNotEmpty())
                                        <div class="mt-1 flex flex-wrap gap-1">
                                            @foreach($post->tags as $t)
                                                <span class="text-[10px] text-slate-400 bg-slate-900 px-1.5 py-0.5 rounded">#{{ $t->name }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-300">{{ $post->author->name ?? 'Admin' }}</td>
                                <td class="px-6 py-4 text-xs text-slate-400">
                                    {{ $post->published_at ? $post->published_at->format('d M Y') : '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    @php $stVal = $post->status->value ?? (string) $post->status; @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                        {{ $stVal === 'published' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-amber-500/10 text-amber-400 border border-amber-500/20' }}">
                                        {{ $post->status->label() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                                    @if($stVal === 'published')
                                        <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="text-xs text-slate-400 hover:text-white">Lihat</a>
                                    @endif
                                    @can('edit posts')
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-xs text-blue-400 hover:text-blue-300 font-semibold">Edit</a>
                                    @endcan
                                    @can('delete posts')
                                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="inline" onsubmit="return confirm('Arsipkan artikel ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs text-rose-400 hover:text-rose-300">Arsip</button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                    Belum ada artikel blog. Klik <strong>+ Tulis Artikel</strong> untuk menerbitkan konten baru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($posts->hasPages())
                <div class="p-4 border-t border-slate-800">{{ $posts->links() }}</div>
            @endif
        </div>
    </div>

    <!-- TAB 2: CATEGORIES & TAGS -->
    <div x-show="tab === 'taxonomy'" x-cloak class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Blog Categories -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-5">
            <h3 class="text-base font-bold text-white">Kategori Blog (`blog_categories`)</h3>
            <form method="POST" action="{{ route('admin.posts.categories.store') }}" class="flex flex-col sm:flex-row gap-2">
                @csrf
                <input type="text" name="name" required placeholder="Nama kategori baru..."
                       class="flex-1 px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-xs text-white">
                <input type="text" name="description" placeholder="Deskripsi singkat..."
                       class="flex-1 px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-xs text-white">
                <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold shrink-0">
                    + Tambah
                </button>
            </form>

            <div class="divide-y divide-slate-800">
                @forelse($categories as $cat)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div>
                            <p class="font-semibold text-white">{{ $cat->name }} <span class="text-slate-500 font-mono">({{ $cat->slug }})</span></p>
                            <p class="text-slate-400">{{ $cat->posts_count }} artikel</p>
                        </div>
                        @can('delete posts')
                            <form method="POST" action="{{ route('admin.posts.categories.destroy', $cat) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-300">Hapus</button>
                            </form>
                        @endcan
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-4">Belum ada kategori blog.</p>
                @endforelse
            </div>
        </div>

        <!-- Blog Tags -->
        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 space-y-5">
            <h3 class="text-base font-bold text-white">Blog Tags (`blog_tags`)</h3>
            <form method="POST" action="{{ route('admin.posts.tags.store') }}" class="flex gap-2">
                @csrf
                <input type="text" name="name" required placeholder="Nama tag baru (contoh: Laravel, SEO)..."
                       class="flex-1 px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-800 text-xs text-white">
                <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold shrink-0">
                    + Tambah Tag
                </button>
            </form>

            <div class="flex flex-wrap gap-2 pt-2">
                @forelse($tags as $tag)
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-800 text-xs text-slate-200">
                        <span>#{{ $tag->name }} <span class="text-slate-500">({{ $tag->posts_count }})</span></span>
                        @can('delete posts')
                            <form method="POST" action="{{ route('admin.posts.tags.destroy', $tag) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-300 font-bold">&times;</button>
                            </form>
                        @endcan
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-4">Belum ada tag terdaftar.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
