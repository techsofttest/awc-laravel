@extends('admin.layouts.app')

@section('title', 'Edit Industry | AWC Admin')
@section('heading', 'Edit Industry: ' . $industry->title)

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('admin.services-industries.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-[#25282A] transition">
            <span>&larr;</span>
            <span>Back to Services &amp; Industries</span>
        </a>
        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $industry->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600 border border-gray-200' }}">
            {{ $industry->is_active ? 'Active' : 'Hidden' }}
        </span>
    </div>

    <form method="POST" action="{{ route('admin.industries.update', $industry) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid lg:grid-cols-3 gap-6 items-start">
            <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                    <h2 class="text-sm font-semibold text-[#25282A]">Industry Details</h2>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Industry Title *</label>
                        <input type="text" name="title" value="{{ old('title', $industry->title) }}" required
                               class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Description</label>
                        <textarea name="description" rows="4"
                                  class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">{{ old('description', $industry->description) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Key Systems / Recommended Equipment</label>
                        <input type="text" name="recommended_equipment" value="{{ old('recommended_equipment', $industry->recommended_equipment) }}" placeholder="e.g. Electric Chain Hoists & Jib Cranes"
                               class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                    </div>
                </div>
            </div>

            @include('admin.partials.seo-fields', ['seoModel' => $industry])
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Industry Image</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        @php $indPreview = $industry->image ?: $industry->image_url; @endphp
                        <div class="border border-dashed border-gray-300 rounded-lg p-4 bg-gray-50/60 flex flex-col items-center justify-center text-center min-h-[140px]">
                            <img id="industry_image_preview" src="{{ $indPreview ?? '' }}" alt="{{ $industry->title }}" class="{{ $indPreview ? '' : 'hidden' }} max-h-32 object-cover rounded mb-2">
                            <div id="industry_image_preview_empty" class="{{ $indPreview ? 'hidden' : '' }} text-xs text-gray-400">No image uploaded</div>
                            <p id="industry_image_preview_name" class="text-xs text-gray-500 truncate max-w-full">{{ $industry->image ? basename($industry->image) : ($industry->image_url ? 'Using fallback link' : 'PNG, JPG or WEBP up to 4MB') }}</p>
                        </div>
                        <input type="file" name="image_file" accept="image/*" data-preview-target="industry_image_preview"
                               class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-gray-300 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-50 cursor-pointer">
                        <div class="pt-2 border-t border-gray-100">
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1">Image Link (Fallback)</label>
                            <input type="text" name="image_url" value="{{ old('image_url', $industry->image_url) }}" placeholder="https://... or /banner/..."
                                   class="w-full rounded-md border border-gray-300 px-3 py-2 text-xs focus:border-[#E46A2A] focus:outline-none">
                            <p class="text-[11px] text-gray-400 mt-1">Used if no image file is present.</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Visibility &amp; Order</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Sort Order</label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', $industry->sort_order) }}"
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                        </div>
                        <label class="flex items-center justify-between text-sm cursor-pointer pt-2 border-t border-gray-100">
                            <span class="text-gray-700">Active on Storefront</span>
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $industry->is_active)) class="h-4 w-4 accent-[#E46A2A] rounded">
                        </label>
                    </div>
                </div>

                <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 flex items-center justify-between gap-3">
                    <a href="{{ route('admin.services-industries.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-sm text-gray-700 hover:bg-gray-50 transition">Cancel</a>
                    <button type="submit" class="flex-1 bg-[#E46A2A] hover:bg-[#C95720] text-white px-5 py-2 rounded-md text-sm font-medium shadow-sm transition">Save Industry</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

