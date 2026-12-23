@extends('admin.layouts.app')

@section('title', 'Categories | AWC Admin')
@section('heading', 'Equipment Categories')

@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.categories.create') }}" class="bg-[#E46A2A] hover:bg-[#C95720] text-white px-4 py-2 rounded text-sm font-medium">+ Add Category</a>
</div>

<div class="bg-white rounded-md border border-gray-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b">
            <tr>
                <th class="px-6 py-3">Order</th>
                <th class="px-6 py-3">Name</th>
                <th class="px-6 py-3">Matching Filter</th>
                <th class="px-6 py-3">Icon</th>
                <th class="px-6 py-3">Products</th>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($categories as $category)
                <tr>
                    <td class="px-6 py-4 text-gray-500">{{ $category->sort_order }}</td>
                    <td class="px-6 py-4 font-medium">{{ $category->name }}</td>
                    <td class="px-6 py-4 text-xs text-gray-600">{{ $category->matching_category }}</td>
                    <td class="px-6 py-4">
                        @if($category->icon && (str_starts_with($category->icon, '/') || str_starts_with($category->icon, 'http')))
                            <img src="{{ $category->icon }}" alt="{{ $category->name }}" class="h-7 w-7 object-contain">
                        @elseif($category->icon)
                            <span class="font-mono text-xs text-gray-500">{{ $category->icon }}</span>
                        @else
                            <span class="text-xs text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">{{ $category->products_count }}</td>
                    <td class="px-6 py-4 text-right space-x-3">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="text-[#E46A2A] hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline" onsubmit="return confirm('Delete category?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

