@extends('admin.layouts.app')

@section('title', ($article->exists ? 'Edit' : 'New') . ' Article | AWC Admin')
@section('heading', $article->exists ? 'Edit Article' : 'New Article')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Top Bar -->
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.news.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-[#25282A] transition">
                <span>&larr;</span>
                <span>Back to News &amp; Updates</span>
            </a>
            @if($article->exists && $article->category)
                <span class="text-gray-300">|</span>
                <span class="text-xs bg-white border border-gray-200 px-2.5 py-1 rounded text-gray-600">{{ $article->category }}</span>
            @endif
        </div>
        @if($article->exists)
            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $article->is_published ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600 border border-gray-200' }}">
                {{ $article->is_published ? 'Published' : 'Draft' }}
            </span>
        @endif
    </div>

    <form method="POST"
          action="{{ $article->exists ? route('admin.news.update', $article) : route('admin.news.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($article->exists) @method('PUT') @endif

        <div class="grid lg:grid-cols-3 gap-6 items-start">
            <!-- Main Column -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Article Content</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Headline, short excerpt, and full editorial body.</p>
                    </div>
                    <div class="p-6 space-y-5">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Title *</label>
                            <input type="text" name="title" value="{{ old('title', $article->title) }}" required
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Summary</label>
                            <textarea name="summary" rows="3"
                                      placeholder="Brief 1–2 sentence overview shown on news cards..."
                                      class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">{{ old('summary', $article->summary) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Full Content</label>
                            <textarea name="content" rows="10"
                                      placeholder="Write the full article content..."
                                      class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">{{ old('content', $article->content) }}</textarea>
                        </div>
                    </div>
                </div>

                @include('admin.partials.seo-fields', ['seoModel' => $article])
            </div>

            <!-- Sidebar Column -->
            <div class="space-y-6">
                <!-- Featured Image -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Featured Image</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="border border-dashed border-gray-300 rounded-lg p-4 bg-gray-50/60 flex flex-col items-center justify-center text-center min-h-[150px]">
                            <img id="news_image_preview"
                                 src="{{ $article->image ?? '' }}"
                                 alt="{{ $article->title }}"
                                 class="{{ $article->image ? '' : 'hidden' }} max-h-32 object-cover rounded mb-2">
                            <div id="news_image_preview_empty" class="{{ $article->image ? 'hidden' : '' }} text-xs text-gray-400">
                                No image uploaded yet
                            </div>
                            <p id="news_image_preview_name" class="text-xs text-gray-500 truncate max-w-full">
                                {{ $article->image ? basename($article->image) : 'PNG, JPG or WEBP up to 4MB' }}
                            </p>
                        </div>
                        <input type="file" name="image_file" accept="image/*" data-preview-target="news_image_preview"
                               class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-gray-300 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-50 cursor-pointer">
                    </div>
                </div>

                <!-- Publishing & Metadata -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                        <h2 class="text-sm font-semibold text-[#25282A]">Publishing &amp; Metadata</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Category *</label>
                            <input type="text" name="category" value="{{ old('category', $article->category ?? 'Product Release') }}" required
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Published Date</label>
                                <input type="text" name="published_date" value="{{ old('published_date', $article->published_date ?? now()->format('F d, Y')) }}"
                                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Read Time</label>
                                <input type="text" name="read_time" value="{{ old('read_time', $article->read_time ?? '4 min read') }}"
                                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Sort Order</label>
                            <input type="number" name="sort_order" value="{{ old('sort_order', $article->sort_order ?? 0) }}"
                                   class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:ring-2 focus:ring-[#E46A2A]/20 focus:outline-none transition">
                        </div>
                        <div class="pt-2 border-t border-gray-100">
                            <label class="flex items-center justify-between text-sm cursor-pointer">
                                <span class="text-gray-700">Published</span>
                                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->exists ? $article->is_published : true)) class="h-4 w-4 accent-[#E46A2A] rounded">
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 flex items-center justify-between gap-3">
                    <a href="{{ route('admin.news.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-sm text-gray-700 hover:bg-gray-50 transition">Cancel</a>
                    <button type="submit" class="flex-1 bg-[#E46A2A] hover:bg-[#C95720] text-white px-5 py-2 rounded-md text-sm font-medium shadow-sm transition">
                        {{ $article->exists ? 'Save Article' : 'Create Article' }}
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
