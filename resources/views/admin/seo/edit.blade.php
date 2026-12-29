@extends('admin.layouts.app')

@section('title', 'Edit SEO: ' . $page->page_name . ' | AWC Admin')
@section('heading', 'Edit SEO: ' . $page->page_name)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('admin.seo.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-[#25282A] transition">
            <span>&larr;</span>
            <span>Back to SEO Manager</span>
        </a>
        <span class="font-mono text-xs bg-white border border-gray-200 px-2.5 py-1 rounded text-gray-600">{{ $page->page_key }}</span>
    </div>

    <form method="POST" action="{{ route('admin.seo.update', $page) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        @include('admin.seo._form', ['page' => $page])
        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.seo.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-sm text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="bg-[#E46A2A] hover:bg-[#C95720] text-white px-5 py-2 rounded-md text-sm font-medium shadow-sm">Save SEO Settings</button>
        </div>
    </form>
</div>
@endsection

