@extends('admin.layouts.app')

@section('title', 'Edit Brand | AWC Admin')
@section('heading', 'Edit Brand: ' . $brand->name)

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Top Bar -->
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.brands.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-[#25282A] transition">
                <span>&larr;</span>
                <span>Back to Brands</span>
            </a>
            <span class="text-gray-300">|</span>
            <span class="font-mono text-xs bg-white border border-gray-200 px-2.5 py-1 rounded text-gray-600">{{ $brand->slug }}</span>
        </div>
        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $brand->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600 border border-gray-200' }}">
            {{ $brand->is_active ? 'Active' : 'Hidden' }}
        </span>
    </div>

    <form method="POST" action="{{ route('admin.brands.update', $brand) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid lg:grid-cols-3 gap-6 items-start">
            <!-- Main Column -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Brand Information</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Name and optional website URL for this OEM or partner brand.</p>
                    </div>
                    <div class="p-6 space-y-5">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Brand Name *</label>
                            <input type="text" name="name" value="{{ old('name', $brand->name) }}" required
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Website URL (Optional)</label>
                            <input type="url" name="website_url" value="{{ old('website_url', $brand->website_url) }}" placeholder="https://example.com"
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar Column -->
            <div class="space-y-6">
                <!-- Logo Upload -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Brand Logo</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="border border-dashed border-gray-300 rounded-lg p-4 bg-gray-50/60 flex flex-col items-center justify-center text-center min-h-[140px]">
                            <img id="brand_logo_preview"
                                 src="{{ $brand->logo ?? '' }}"
                                 alt="{{ $brand->name }}"
                                 class="{{ $brand->logo ? '' : 'hidden' }} max-h-24 object-contain mb-2">
                            <div id="brand_logo_preview_empty" class="{{ $brand->logo ? 'hidden' : '' }} text-xs text-gray-400">
                                No logo uploaded
                            </div>
                            <p id="brand_logo_preview_name" class="text-xs text-gray-500 truncate max-w-full">
                                {{ $brand->logo ? basename($brand->logo) : 'SVG, PNG or WEBP up to 4MB' }}
                            </p>
                        </div>
                        <input type="file" name="logo_file" accept="image/*,.svg" data-preview-target="brand_logo_preview"
                               class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-gray-300 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-50 cursor-pointer">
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
                            <input type="number" name="sort_order" value="{{ old('sort_order', $brand->sort_order) }}"
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                        <div class="pt-2 border-t border-gray-100">
                            <label class="flex items-center justify-between text-sm cursor-pointer">
                                <span class="text-gray-700">Active on Storefront</span>
                                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $brand->is_active)) class="h-4 w-4 accent-[#E46A2A] rounded">
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 flex items-center justify-between gap-3">
                    <a href="{{ route('admin.brands.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-sm text-gray-700 hover:bg-gray-50 transition">Cancel</a>
                    <button type="submit" class="flex-1 bg-[#E46A2A] hover:bg-[#C95720] text-white px-5 py-2 rounded-md text-sm font-medium shadow-sm transition">
                        Save Brand
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

