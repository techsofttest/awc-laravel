@extends('admin.layouts.app')

@section('title', 'Edit Banner Slide | AWC Admin')
@section('heading', 'Edit Banner Slide')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.banners.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-[#25282A] transition">
                <span>&larr;</span>
                <span>Back to Home Banner</span>
            </a>
            <span class="text-gray-300">|</span>
            <span class="uppercase text-xs bg-white border border-gray-200 px-2.5 py-1 rounded text-gray-600">{{ $slide->media_type }}</span>
        </div>
        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $slide->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600 border border-gray-200' }}">
            {{ $slide->is_active ? 'Active' : 'Hidden' }}
        </span>
    </div>

    <form method="POST" action="{{ route('admin.banners.update', $slide) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid lg:grid-cols-3 gap-6 items-start">
            <!-- Main Column -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Slide Copy &amp; Call to Action</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Leave blank to use the default hero headline and button.</p>
                    </div>
                    <div class="p-6 space-y-5">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Headline</label>
                            <input type="text" name="title" value="{{ old('title', $slide->title) }}" placeholder="Products Engineered to lift and move safely."
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Subtitle (Optional)</label>
                            <input type="text" name="subtitle" value="{{ old('subtitle', $slide->subtitle) }}"
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">CTA Button Text</label>
                                <input type="text" name="cta_text" value="{{ old('cta_text', $slide->cta_text) }}" placeholder="Explore products"
                                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">CTA Link</label>
                                <input type="text" name="cta_link" value="{{ old('cta_link', $slide->cta_link) }}" placeholder="#products"
                                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm font-mono focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Column -->
            <div class="space-y-6">
                <!-- Media Upload -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Banner Media</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="border border-dashed border-gray-300 rounded-lg p-3.5 bg-gray-50/60 flex flex-col items-center justify-center text-center min-h-[140px]">
                            @if($slide->media_type === 'video')
                                <video src="{{ $slide->media_path }}" poster="{{ $slide->poster_path }}" controls muted playsinline class="max-h-32 w-full object-cover rounded mb-2 bg-black"></video>
                                <img id="banner_media_preview" src="" alt="" class="hidden max-h-32 object-contain rounded mb-2">
                            @else
                                <img id="banner_media_preview" src="{{ $slide->media_path }}" alt="{{ $slide->title ?? 'Banner' }}" class="max-h-32 object-contain rounded mb-2">
                            @endif
                            <p id="banner_media_preview_name" class="text-xs text-gray-500 truncate max-w-full">
                                {{ basename($slide->media_path) }}
                            </p>
                        </div>
                        <input type="file" name="media_file" accept="image/*,video/*" data-preview-target="banner_media_preview"
                               class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-gray-300 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-50 cursor-pointer">

                        <div class="pt-4 border-t border-gray-100">
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Poster Image (Video)</label>
                            <div class="border border-dashed border-gray-300 rounded-lg p-3 bg-gray-50/60 flex flex-col items-center justify-center text-center min-h-[90px] mb-2">
                                <img id="banner_poster_preview"
                                     src="{{ $slide->poster_path ?? '' }}"
                                     alt="Poster"
                                     class="{{ $slide->poster_path ? '' : 'hidden' }} max-h-20 object-contain rounded mb-1">
                                <div id="banner_poster_preview_empty" class="{{ $slide->poster_path ? 'hidden' : '' }} text-xs text-gray-400">
                                    No poster uploaded
                                </div>
                                <p id="banner_poster_preview_name" class="text-xs text-gray-500 truncate max-w-full">
                                    {{ $slide->poster_path ? basename($slide->poster_path) : 'Optional video poster' }}
                                </p>
                            </div>
                            <input type="file" name="poster_file" accept="image/*" data-preview-target="banner_poster_preview"
                                   class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-gray-300 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-50 cursor-pointer">
                        </div>
                    </div>
                </div>

                <!-- Ordering & Visibility -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Visibility &amp; Order</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Sort Order</label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', $slide->sort_order) }}"
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                        <div class="pt-2 border-t border-gray-100">
                            <label class="flex items-center justify-between text-sm cursor-pointer">
                                <span class="text-gray-700">Active on Homepage</span>
                                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $slide->is_active)) class="h-4 w-4 accent-[#E46A2A] rounded">
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 flex items-center justify-between gap-3">
                    <a href="{{ route('admin.banners.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-sm text-gray-700 hover:bg-gray-50 transition">Cancel</a>
                    <button type="submit" class="flex-1 bg-[#E46A2A] hover:bg-[#C95720] text-white px-5 py-2 rounded-md text-sm font-medium shadow-sm transition">
                        Save Slide
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

