@extends('admin.layouts.app')

@section('title', ($category->exists ? 'Edit' : 'Add') . ' Category | AWC Admin')
@section('heading', $category->exists ? 'Edit Category' : 'Add Category')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Top Bar -->
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-[#25282A] transition">
                <span>&larr;</span>
                <span>Back to Categories</span>
            </a>
            @if($category->exists && $category->slug)
                <span class="text-gray-300">|</span>
                <span class="font-mono text-xs bg-white border border-gray-200 px-2.5 py-1 rounded text-gray-600">{{ $category->slug }}</span>
            @endif
        </div>
        @if($category->exists)
            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $category->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600 border border-gray-200' }}">
                {{ $category->is_active ? 'Active' : 'Hidden' }}
            </span>
        @endif
    </div>

    <form method="POST"
          action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($category->exists) @method('PUT') @endif

        <div class="grid lg:grid-cols-3 gap-6 items-start">
            <!-- Main Column -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Category Details</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Name and storefront filter mapping for this equipment category.</p>
                    </div>
                    <div class="p-6 space-y-5">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Category Name *</label>
                            <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Matching Frontend Filter</label>
                            <input type="text" name="matching_category" value="{{ old('matching_category', $category->matching_category ?? 'All products') }}"
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                            <p class="text-xs text-gray-400 mt-1">Used to match products when filtering on the storefront.</p>
                        </div>
                    </div>
                </div>

                <!-- Category Banner / Image -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Category Image</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Optional cover or thumbnail image for category cards.</p>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="border border-dashed border-gray-300 rounded-lg p-4 bg-gray-50/60 flex flex-col items-center justify-center text-center min-h-[140px]">
                            <img id="category_image_preview"
                                 src="{{ $category->image ?? '' }}"
                                 alt="{{ $category->name }}"
                                 class="{{ $category->image ? '' : 'hidden' }} max-h-32 object-contain rounded mb-2">
                            <div id="category_image_preview_empty" class="{{ $category->image ? 'hidden' : '' }} text-xs text-gray-400">
                                No category image uploaded
                            </div>
                            <p id="category_image_preview_name" class="text-xs text-gray-500 truncate max-w-full">
                                {{ $category->image ? basename($category->image) : 'PNG, JPG or WEBP up to 4MB' }}
                            </p>
                        </div>
                        <input type="file" name="image_file" accept="image/*" data-preview-target="category_image_preview"
                               class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-gray-300 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-50 cursor-pointer">
                    </div>
                </div>

                @include('admin.partials.seo-fields', ['seoModel' => $category])
            </div>

            <!-- Sidebar Column -->
            <div class="space-y-6">
                <!-- Category Icon -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Category Icon</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        @php $hasIconFile = $category->icon && (str_starts_with($category->icon, '/') || str_starts_with($category->icon, 'http')); @endphp
                        <div class="border border-dashed border-gray-300 rounded-lg p-4 bg-gray-50/60 flex flex-col items-center justify-center text-center min-h-[110px]">
                            <img id="category_icon_preview"
                                 src="{{ $hasIconFile ? $category->icon : '' }}"
                                 alt="Category icon"
                                 class="{{ $hasIconFile ? '' : 'hidden' }} h-14 w-14 object-contain mb-2">
                            <div id="category_icon_preview_empty" class="{{ $hasIconFile ? 'hidden' : '' }} text-xs text-gray-400">
                                No icon uploaded
                            </div>
                            <p id="category_icon_preview_name" class="text-xs text-gray-500 truncate max-w-full">
                                {{ $category->icon ? basename($category->icon) : 'SVG, PNG or WEBP up to 2MB' }}
                            </p>
                        </div>
                        <input type="file" name="icon_file" accept="image/*,.svg" data-preview-target="category_icon_preview"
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
                            <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                        <div class="pt-2 border-t border-gray-100">
                            <label class="flex items-center justify-between text-sm cursor-pointer">
                                <span class="text-gray-700">Active on Storefront</span>
                                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->exists ? $category->is_active : true)) class="h-4 w-4 accent-[#E46A2A] rounded">
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 flex items-center justify-between gap-3">
                    <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-sm text-gray-700 hover:bg-gray-50 transition">Cancel</a>
                    <button type="submit" class="flex-1 bg-[#E46A2A] hover:bg-[#C95720] text-white px-5 py-2 rounded-md text-sm font-medium shadow-sm transition">
                        {{ $category->exists ? 'Save Category' : 'Create Category' }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
