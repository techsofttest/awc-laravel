<div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
        <h2 class="text-sm font-semibold text-[#25282A]">Page Identification</h2>
    </div>
    <div class="p-6 grid sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Page Key *</label>
            <input type="text" name="page_key" value="{{ old('page_key', $page?->page_key) }}" {{ $page ? 'readonly' : 'required' }}
                   placeholder="e.g. about"
                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm font-mono {{ $page ? 'bg-gray-50 text-gray-500' : '' }} focus:border-[#E46A2A] focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Page Name *</label>
            <input type="text" name="page_name" value="{{ old('page_name', $page?->page_name) }}" required
                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Route Path</label>
            <input type="text" name="route_path" value="{{ old('route_path', $page?->route_path) }}" placeholder="/about"
                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm font-mono focus:border-[#E46A2A] focus:outline-none">
        </div>
    </div>
</div>

<div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
        <h2 class="text-sm font-semibold text-[#25282A]">Search Engine Meta Tags</h2>
    </div>
    <div class="p-6 space-y-4">
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Meta Title</label>
            <input type="text" name="meta_title" value="{{ old('meta_title', $page?->meta_title) }}"
                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Meta Description</label>
            <textarea name="meta_description" rows="3"
                      class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">{{ old('meta_description', $page?->meta_description) }}</textarea>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Meta Keywords</label>
                <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $page?->meta_keywords) }}" placeholder="keyword 1, keyword 2, ..."
                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Canonical URL</label>
                <input type="text" name="canonical_url" value="{{ old('canonical_url', $page?->canonical_url) }}" placeholder="Leave blank to use route path"
                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm font-mono focus:border-[#E46A2A] focus:outline-none">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Robots Directive *</label>
            <select name="robots" class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm bg-white focus:border-[#E46A2A] focus:outline-none">
                @php $robots = old('robots', $page?->robots ?? 'index, follow'); @endphp
                <option value="index, follow" @selected($robots === 'index, follow')>index, follow</option>
                <option value="noindex, follow" @selected($robots === 'noindex, follow')>noindex, follow</option>
                <option value="index, nofollow" @selected($robots === 'index, nofollow')>index, nofollow</option>
                <option value="noindex, nofollow" @selected($robots === 'noindex, nofollow')>noindex, nofollow</option>
            </select>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
        <h2 class="text-sm font-semibold text-[#25282A]">Open Graph &amp; Twitter Social Cards</h2>
    </div>
    <div class="p-6 space-y-4">
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">OG Title</label>
                <input type="text" name="og_title" value="{{ old('og_title', $page?->og_title) }}" placeholder="Defaults to Meta Title"
                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">OG Type</label>
                    <select name="og_type" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm bg-white focus:border-[#E46A2A] focus:outline-none">
                        @php $ogType = old('og_type', $page?->og_type ?? 'website'); @endphp
                        <option value="website" @selected($ogType === 'website')>website</option>
                        <option value="article" @selected($ogType === 'article')>article</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Twitter Card</label>
                    <select name="twitter_card" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm bg-white focus:border-[#E46A2A] focus:outline-none">
                        @php $tw = old('twitter_card', $page?->twitter_card ?? 'summary_large_image'); @endphp
                        <option value="summary_large_image" @selected($tw === 'summary_large_image')>summary_large_image</option>
                        <option value="summary" @selected($tw === 'summary')>summary</option>
                    </select>
                </div>
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">OG Description</label>
            <textarea name="og_description" rows="2" placeholder="Defaults to Meta Description"
                      class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">{{ old('og_description', $page?->og_description) }}</textarea>
        </div>
        <div class="grid sm:grid-cols-2 gap-4 items-start">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Upload OG Image</label>
                <input type="file" name="og_image_file" accept="image/*"
                       class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-gray-300 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-50 cursor-pointer">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">OG Image Link (Fallback)</label>
                <input type="text" name="og_image_url" value="{{ old('og_image_url', $page?->og_image_url) }}" placeholder="https://... or /banner/..."
                       class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-xs font-mono focus:border-[#E46A2A] focus:outline-none">
                @if($page?->og_image || $page?->og_image_url)
                    <img src="{{ $page->og_image ?: $page->og_image_url }}" alt="OG Preview" class="mt-2 h-16 rounded border border-gray-200 object-cover">
                @endif
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
        <h2 class="text-sm font-semibold text-[#25282A]">Structured Data (JSON-LD)</h2>
    </div>
    <div class="p-6">
        <textarea name="schema_json" rows="5" placeholder='{"@context": "https://schema.org", ...}'
                  class="w-full rounded-md border border-gray-300 bg-gray-50 px-3.5 py-2 text-xs font-mono focus:bg-white focus:border-[#E46A2A] focus:outline-none">{{ old('schema_json', $page?->schema_json) }}</textarea>
    </div>
</div>

