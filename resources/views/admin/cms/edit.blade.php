@extends('admin.layouts.app')

@section('title', 'Edit CMS Section | AWC Admin')
@section('heading', 'Edit CMS Section: ' . $section->section_name)

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Top Bar -->
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.cms.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-[#25282A] transition">
                <span>&larr;</span>
                <span>Back to CMS Sections</span>
            </a>
            <span class="text-gray-300">|</span>
            <span class="font-mono text-xs bg-white border border-gray-200 px-2.5 py-1 rounded text-gray-600">{{ $section->slug }}</span>
        </div>
    </div>

    <form id="cms_edit_form" method="POST" action="{{ route('admin.cms.update', $section) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid lg:grid-cols-3 gap-6 items-start">
            <!-- Main Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Content Card -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Section Content</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Headings, eyebrow label, and body copy displayed in this section.</p>
                    </div>
                    <div class="p-6 space-y-5">
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Section Name *</label>
                                <input type="text" name="section_name" value="{{ old('section_name', $section->section_name) }}" required
                                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Label / Eyebrow</label>
                                <input type="text" name="label" value="{{ old('label', $section->label) }}"
                                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Heading / Title</label>
                            <input type="text" name="title" value="{{ old('title', $section->title) }}"
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Description</label>
                            <textarea name="description" id="cms_description_input" class="hidden">{{ old('description', $section->description) }}</textarea>
                            <div class="rounded-md border border-gray-300 overflow-hidden bg-white">
                                <div id="cms_description_editor" class="min-h-[260px] text-sm">{!! old('description', $section->description) !!}</div>
                            </div>
                            <p class="text-xs text-gray-400 mt-1.5">Supports headings, lists, links, bold/italic formatting, and long-form legal or page content.</p>
                        </div>
                    </div>
                </div>

                <!-- CTA Card -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Call to Action</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Optional action button label and destination route.</p>
                    </div>
                    <div class="p-6 grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">CTA Button Text</label>
                            <input type="text" name="cta_text" value="{{ old('cta_text', $section->cta_text) }}"
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">CTA Link</label>
                            <input type="text" name="cta_link" value="{{ old('cta_link', $section->cta_link) }}"
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm font-mono focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                    </div>
                </div>

                <!-- Structured Data Card -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Extra Structured Data (JSON)</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Cards, pillars, or custom key-value lists consumed by the frontend.</p>
                    </div>
                    <div class="p-6">
                        <textarea name="extra_data_json" rows="9"
                                  class="w-full rounded-md border border-gray-300 bg-gray-50 px-3.5 py-2.5 text-xs font-mono focus:bg-white focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">{{ old('extra_data_json', $section->extra_data ? json_encode($section->extra_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Sidebar Column -->
            <div class="space-y-6">
                <!-- Media Card -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Section Media</h2>
                    </div>
                    <div class="p-6 space-y-5">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Media Type</label>
                            <select name="media_type" class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm bg-white focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                                <option value="image" @selected(old('media_type', $section->media_type) === 'image')>Image</option>
                                <option value="video" @selected(old('media_type', $section->media_type) === 'video')>Video</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Upload Media (Image / Video)</label>
                            <div class="border border-dashed border-gray-300 rounded-lg p-3.5 bg-gray-50/60 flex flex-col items-center justify-center text-center min-h-[120px] mb-2.5">
                                <img id="cms_media_preview"
                                     src="{{ ($section->media_url && $section->media_type === 'image') ? $section->media_url : '' }}"
                                     alt="Current media"
                                     class="{{ ($section->media_url && $section->media_type === 'image') ? '' : 'hidden' }} max-h-28 object-contain rounded mb-2">
                                <div id="cms_media_preview_empty" class="{{ $section->media_url ? 'hidden' : '' }} text-xs text-gray-400">
                                    No media uploaded
                                </div>
                                <p id="cms_media_preview_name" class="text-xs text-gray-500 truncate max-w-full">
                                    {{ $section->media_url ? basename($section->media_url) : 'Image or MP4/WEBM up to 50MB' }}
                                </p>
                            </div>
                            <input type="file" name="media_file" accept="image/*,video/*" data-preview-target="cms_media_preview"
                                   class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-gray-300 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-50 cursor-pointer">
                        </div>

                        <div class="pt-4 border-t border-gray-100">
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Poster Image (Video)</label>
                            <div class="border border-dashed border-gray-300 rounded-lg p-3.5 bg-gray-50/60 flex flex-col items-center justify-center text-center min-h-[100px] mb-2.5">
                                <img id="cms_poster_preview"
                                     src="{{ $section->poster_url ?? '' }}"
                                     alt="Current poster"
                                     class="{{ $section->poster_url ? '' : 'hidden' }} max-h-24 object-contain rounded mb-2">
                                <div id="cms_poster_preview_empty" class="{{ $section->poster_url ? 'hidden' : '' }} text-xs text-gray-400">
                                    No poster uploaded
                                </div>
                                <p id="cms_poster_preview_name" class="text-xs text-gray-500 truncate max-w-full">
                                    {{ $section->poster_url ? basename($section->poster_url) : 'PNG, JPG or WEBP up to 4MB' }}
                                </p>
                            </div>
                            <input type="file" name="poster_file" accept="image/*" data-preview-target="cms_poster_preview"
                                   class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-gray-300 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-50 cursor-pointer">
                        </div>
                    </div>
                </div>

                <!-- Ordering Card -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Ordering</h2>
                    </div>
                    <div class="p-6">
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $section->sort_order) }}"
                               class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 flex items-center justify-between gap-3">
                    <a href="{{ route('admin.cms.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-sm text-gray-700 hover:bg-gray-50 transition">Cancel</a>
                    <button type="submit" class="flex-1 bg-[#E46A2A] hover:bg-[#C95720] text-white px-5 py-2 rounded-md text-sm font-medium shadow-sm transition">
                        Save Changes
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const editorEl = document.getElementById('cms_description_editor');
    const hiddenInput = document.getElementById('cms_description_input');
    const formEl = document.getElementById('cms_edit_form');
    if (!editorEl || !hiddenInput || typeof Quill === 'undefined') return;

    const quill = new Quill(editorEl, {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ header: [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['blockquote', 'link'],
                ['clean']
            ]
        }
    });

    const syncDescription = function () {
        const html = quill.getSemanticHTML ? quill.getSemanticHTML() : quill.root.innerHTML;
        hiddenInput.value = (quill.getText().trim() === '' && !html.includes('<img')) ? '' : html;
    };

    quill.on('text-change', syncDescription);
    if (formEl) {
        formEl.addEventListener('submit', syncDescription);
    }
});
</script>
@endsection
