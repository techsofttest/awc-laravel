@extends('admin.layouts.app')

@section('title', 'Products | AWC Admin')
@section('heading', 'Products Catalogue')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <form method="GET" class="flex flex-wrap items-center gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or SKU code..."
               class="rounded border border-gray-300 bg-white px-3 py-2 text-sm w-60">
        <select name="category_id" class="rounded border border-gray-300 bg-white px-3 py-2 text-sm">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-[#25282A] text-white px-4 py-2 rounded text-sm">Filter</button>
    </form>

    <a href="{{ route('admin.products.create') }}" class="bg-[#E46A2A] hover:bg-[#C95720] text-white px-4 py-2 rounded text-sm font-medium">
        + Add Product
    </a>
</div>

<div class="bg-white rounded-md border border-gray-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b">
            <tr>
                <th class="px-6 py-3">Product</th>
                <th class="px-6 py-3">Code</th>
                <th class="px-6 py-3">Category</th>
                <th class="px-6 py-3">Capacity / Lift</th>
                <th class="px-6 py-3">Availability</th>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($products as $product)
                <tr>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if($product->image)
                                <img src="{{ $product->image }}" alt="" class="h-10 w-10 object-cover rounded bg-gray-100">
                            @endif
                            <div>
                                <div class="font-medium">{{ $product->name }}</div>
                                @if($product->featured)
                                    <span class="text-[10px] uppercase font-semibold text-[#E46A2A]">Featured</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 font-mono text-xs">{{ $product->code }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $product->category->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-xs text-gray-600">{{ $product->capacity }} / {{ $product->lift }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-0.5 rounded text-xs {{ $product->availability === 'In stock' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                            {{ $product->availability }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-3">
                        <a href="{{ route('admin.products.edit', $product) }}" class="text-[#E46A2A] hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Delete this product?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $products->links() }}</div>
@endsection

