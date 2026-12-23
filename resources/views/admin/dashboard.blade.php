@extends('admin.layouts.app')

@section('title', 'Dashboard | AWC Admin')
@section('heading', 'Overview')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white p-5 rounded-md border border-gray-200">
        <p class="text-xs uppercase tracking-wider text-gray-500">Products</p>
        <p class="text-3xl font-bold mt-2">{{ $stats['products'] }}</p>
        <a href="{{ route('admin.products.index') }}" class="text-xs text-[#E46A2A] hover:underline mt-2 inline-block">Manage products &rarr;</a>
    </div>
    <div class="bg-white p-5 rounded-md border border-gray-200">
        <p class="text-xs uppercase tracking-wider text-gray-500">Categories / Brands</p>
        <p class="text-3xl font-bold mt-2">{{ $stats['categories'] }} <span class="text-base font-normal text-gray-400">/ {{ $stats['brands'] }}</span></p>
        <a href="{{ route('admin.categories.index') }}" class="text-xs text-[#E46A2A] hover:underline mt-2 inline-block">Manage taxonomy &rarr;</a>
    </div>
    <div class="bg-white p-5 rounded-md border border-gray-200">
        <p class="text-xs uppercase tracking-wider text-gray-500">CMS Sections</p>
        <p class="text-3xl font-bold mt-2">{{ $stats['cms_sections'] }}</p>
        <a href="{{ route('admin.cms.index') }}" class="text-xs text-[#E46A2A] hover:underline mt-2 inline-block">Edit page sections &rarr;</a>
    </div>
</div>

<div class="grid gap-6">
    <!-- Featured Products -->
    <div class="bg-white rounded-md border border-gray-200 p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-semibold text-base">Featured Products</h2>
            <a href="{{ route('admin.products.create') }}" class="text-xs bg-[#E46A2A] text-white px-3 py-1.5 rounded hover:bg-[#C95720]">+ Add Product</a>
        </div>
        @foreach($featuredProducts as $product)
            <div class="py-3 border-b last:border-0 border-gray-100 flex items-center justify-between text-sm">
                <div>
                    <p class="font-medium">{{ $product->name }}</p>
                    <p class="text-xs text-gray-500">{{ $product->code }} &bull; {{ $product->category->name ?? 'Uncategorized' }}</p>
                </div>
                <a href="{{ route('admin.products.edit', $product) }}" class="text-xs text-[#E46A2A] hover:underline">Edit</a>
            </div>
        @endforeach
    </div>
</div>
@endsection

