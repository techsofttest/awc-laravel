@extends('admin.layouts.app')

@section('title', 'SEO Manager | AWC Admin')
@section('heading', 'SEO Manager (All Pages)')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-gray-600">
            Manage meta titles, descriptions, keywords, canonical URLs, robots directives, and Open Graph / Twitter metadata for all storefront pages.
        </p>
        <a href="{{ route('admin.seo.create') }}" class="bg-[#E46A2A] hover:bg-[#C95720] text-white px-4 py-2 rounded-md text-sm font-medium shadow-sm transition">
            + Add Page SEO
        </a>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold">Page</th>
                        <th class="px-5 py-3 text-left font-semibold">Route</th>
                        <th class="px-5 py-3 text-left font-semibold">Meta Title</th>
                        <th class="px-5 py-3 text-left font-semibold">Robots</th>
                        <th class="px-5 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pages as $page)
                        <tr class="hover:bg-gray-50/60">
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#25282A]">{{ $page->page_name }}</div>
                                <div class="text-xs font-mono text-gray-400">{{ $page->page_key }}</div>
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-gray-600">
                                {{ $page->route_path ?: '—' }}
                            </td>
                            <td class="px-5 py-3.5 max-w-md">
                                <div class="truncate font-medium text-gray-800">{{ $page->meta_title ?: '—' }}</div>
                                @if($page->meta_description)
                                    <div class="truncate text-xs text-gray-500 mt-0.5">{{ $page->meta_description }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2 py-0.5 rounded text-xs font-mono {{ str_contains($page->robots, 'noindex') ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                    {{ $page->robots }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.seo.edit', $page) }}" class="text-xs font-medium text-[#E46A2A] hover:underline mr-3">Edit SEO</a>
                                <form method="POST" action="{{ route('admin.seo.destroy', $page) }}" class="inline" onsubmit="return confirm('Delete this SEO page entry?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-500">No SEO page entries found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

