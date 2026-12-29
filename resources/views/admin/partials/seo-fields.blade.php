@php
    $seoModel = $seoModel ?? null;
@endphp
<div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60 flex items-center justify-between">
        <div>
            <h2 class="text-sm font-semibold text-[#25282A]">SEO &amp; Social Metadata</h2>
            <p class="text-xs text-gray-500 mt-0.5">Optional overrides. Leave blank to automatically fall back to this item's title, description, and image.</p>
        </div>
        <span class="text-[11px] font-medium px-2 py-0.5 rounded bg-gray-100 text-gray-600">Optional</span>
    </div>
    <div class="p-6 space-y-4">
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Meta Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $seoModel?->meta_title) }}" placeholder="Leave blank for automatic fallback"
                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Robots Directive</label>
                <select name="robots" class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm bg-white focus:border-[#E46A2A] focus:outline-none">
                    @php $curRobots = old('robots', $seoModel?->robots ?? ''); @endphp
                    <option value="" @selected($curRobots === '')>Default (index, follow)</option>
                    <option value="index, follow" @selected($curRobots === 'index, follow')>index, follow</option>
                    <option value="noindex, follow" @selected($curRobots === 'noindex, follow')>noindex, follow</option>
                    <option value="index, nofollow" @selected($curRobots === 'index, nofollow')>index, nofollow</option>
                    <option value="noindex, nofollow" @selected($curRobots === 'noindex, nofollow')>noindex, nofollow</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Meta Description</label>
            <textarea name="meta_description" rows="2" placeholder="Recommended 140–160 characters..."
                      class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">{{ old('meta_description', $seoModel?->meta_description) }}</textarea>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Meta Keywords</label>
                <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $seoModel?->meta_keywords) }}" placeholder="keyword 1, keyword 2, keyword 3"
                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Canonical URL</label>
                <input type="text" name="canonical_url" value="{{ old('canonical_url', $seoModel?->canonical_url) }}" placeholder="https://... or /path"
                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm font-mono focus:border-[#E46A2A] focus:outline-none">
            </div>
        </div>

        <div class="pt-3 border-t border-gray-100 grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Open Graph Title</label>
                <input type="text" name="og_title" value="{{ old('og_title', $seoModel?->og_title) }}" placeholder="Defaults to Meta Title"
                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Open Graph Image (Upload or Path)</label>
                <div class="space-y-2">
                    <input type="file" name="og_image_file" accept="image/*"
                           class="w-full text-xs text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-gray-300 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-50 cursor-pointer">
                    <input type="text" name="og_image" value="{{ old('og_image', $seoModel?->og_image) }}" placeholder="Current path or external URL"
                           class="w-full rounded-md border border-gray-300 px-3 py-1.5 text-xs font-mono focus:border-[#E46A2A] focus:outline-none">
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Open Graph Description</label>
            <textarea name="og_description" rows="2" placeholder="Defaults to Meta Description"
                      class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">{{ old('og_description', $seoModel?->og_description) }}</textarea>
        </div>
    </div>
</div>

