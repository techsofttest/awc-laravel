@extends('admin.layouts.app')

@section('title', 'Add SEO Page | AWC Admin')
@section('heading', 'Add SEO Page')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.seo.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-[#25282A] transition">
            <span>&larr;</span>
            <span>Back to SEO Manager</span>
        </a>
    </div>

    <form method="POST" action="{{ route('admin.seo.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @include('admin.seo._form', ['page' => null])
        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.seo.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-sm text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="bg-[#E46A2A] hover:bg-[#C95720] text-white px-5 py-2 rounded-md text-sm font-medium shadow-sm">Create SEO Page</button>
        </div>
    </form>
</div>
@endsection

