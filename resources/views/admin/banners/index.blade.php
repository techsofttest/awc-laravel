@extends('admin.layouts.app')

@section('title', 'Home Banner | AWC Admin')
@section('heading', 'Home Page Banner')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Info Banner -->
    <div class="rounded-lg bg-white border border-gray-200 px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 text-sm">
        <div class="text-gray-600">
            <span class="font-semibold text-[#25282A]">Display mode:</span>
            @php $activeCount = $slides->where('is_active', true)->count(); @endphp
            @if($activeCount === 0)
                <span>No active slides uploaded — frontend shows default hero video.</span>
            @elseif($activeCount === 1)
                <span>1 active item — displayed as a static full-screen banner.</span>
            @else
                <span class="text-[#E46A2A] font-medium">{{ $activeCount }} active items — automatically displayed as a homepage slideshow.</span>
            @endif
        </div>
        <span class="text-xs text-gray-400">Supports Images (JPG, PNG, WEBP, GIF) &amp; Videos (MP4, WEBM, MOV)</span>
    </div>

    <!-- Upload New Slide(s) -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
            <h2 class="text-sm font-semibold text-[#25282A]">Upload Banner Media</h2>
            <p class="text-xs text-gray-500 mt-0.5">Select one or multiple images/videos to add them to the homepage hero banner.</p>
        </div>
        <form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Media File(s) * (Image or Video)</label>
                    <input type="file" name="media_files[]" multiple required accept="image/*,video/*"
                           class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-gray-300 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-50 cursor-pointer">
                    <p class="text-[11px] text-gray-400 mt-1">Hold Ctrl / Shift to select multiple files at once.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Video Poster Image (Optional)</label>
                    <input type="file" name="poster_file" accept="image/*"
                           class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-gray-300 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-50 cursor-pointer">
                </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Headline (Optional)</label>
                    <input type="text" name="title" placeholder="Products Engineered to lift and move safely."
                           class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">CTA Text (Optional)</label>
                    <input type="text" name="cta_text" placeholder="Explore products"
                           class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">CTA Link (Optional)</label>
                    <input type="text" name="cta_link" placeholder="#products"
                           class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm font-mono focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none">
                </div>
            </div>

            <div class="flex justify-end pt-1">
                <button type="submit" class="bg-[#E46A2A] hover:bg-[#C95720] text-white px-5 py-2 rounded-md text-sm font-medium shadow-sm transition">
                    + Upload Banner Slide(s)
                </button>
            </div>
        </form>
    </div>

    <!-- Slides List -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-[#25282A]">Banner Slides ({{ $slides->count() }})</h2>
        </div>

        @if($slides->isEmpty())
            <div class="p-10 text-center text-sm text-gray-500">
                No banner slides uploaded yet. Upload one or more images/videos above.
            </div>
        @else
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b">
                    <tr>
                        <th class="px-6 py-3">Order</th>
                        <th class="px-6 py-3">Preview</th>
                        <th class="px-6 py-3">Type</th>
                        <th class="px-6 py-3">Headline / CTA</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($slides as $slide)
                        <tr>
                            <td class="px-6 py-4 text-gray-500">{{ $slide->sort_order }}</td>
                            <td class="px-6 py-4">
                                @if($slide->media_type === 'video')
                                    <video src="{{ $slide->media_path }}" poster="{{ $slide->poster_path }}" muted playsinline class="h-14 w-24 object-cover rounded border border-gray-200 bg-black"></video>
                                @else
                                    <img src="{{ $slide->media_path }}" alt="{{ $slide->title ?? 'Banner' }}" class="h-14 w-24 object-cover rounded border border-gray-200">
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 rounded text-xs font-medium uppercase {{ $slide->media_type === 'video' ? 'bg-indigo-50 text-indigo-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $slide->media_type }}
                                </span>
                            </td>
                            <td class="px-6 py-4 max-w-xs">
                                <p class="font-medium text-[#25282A] truncate">{{ $slide->title ?: 'Default Hero Headline' }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $slide->cta_text ?: 'Explore products' }} ({{ $slide->cta_link ?: '#products' }})</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 rounded text-xs {{ $slide->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $slide->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-3">
                                <a href="{{ route('admin.banners.edit', $slide) }}" class="text-[#E46A2A] hover:underline font-medium">Edit</a>
                                <form method="POST" action="{{ route('admin.banners.destroy', $slide) }}" class="inline" onsubmit="return confirm('Delete this banner slide?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection

