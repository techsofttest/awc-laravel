@extends('admin.layouts.app')

@section('title', 'Brands | AWC Admin')
@section('heading', 'Partner & OEM Brands')

@section('content')
<div class="bg-white rounded-md border border-gray-200 p-6 mb-6">
    <h2 class="text-sm font-semibold mb-4">Add New Brand</h2>
    <form method="POST" action="{{ route('admin.brands.store') }}" enctype="multipart/form-data" class="grid sm:grid-cols-4 gap-3 items-end">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Brand Name *</label>
            <input type="text" name="name" required class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Logo Upload</label>
            <input type="file" name="logo_file" accept="image/*,.svg" class="w-full text-sm file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Sort Order</label>
            <input type="number" name="sort_order" value="0" class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
        </div>
        <button type="submit" class="bg-[#E46A2A] hover:bg-[#C95720] text-white px-4 py-2 rounded text-sm font-medium">+ Add Brand</button>
    </form>
</div>

<div class="bg-white rounded-md border border-gray-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b">
            <tr>
                <th class="px-6 py-3">Order</th>
                <th class="px-6 py-3">Name</th>
                <th class="px-6 py-3">Logo</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($brands as $brand)
                <tr>
                    <td class="px-6 py-3 text-gray-500">{{ $brand->sort_order }}</td>
                    <td class="px-6 py-3 font-medium">{{ $brand->name }}</td>
                    <td class="px-6 py-3">
                        @if($brand->logo)
                            <img src="{{ $brand->logo }}" alt="{{ $brand->name }}" class="h-8 max-w-[120px] object-contain">
                        @else
                            <span class="text-xs text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-3">
                        <span class="px-2 py-0.5 rounded text-xs {{ $brand->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                            {{ $brand->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </td>
                    <td class="px-6 py-3 text-right space-x-3">
                        <a href="{{ route('admin.brands.edit', $brand) }}" class="text-[#E46A2A] hover:underline text-xs font-medium">Edit</a>
                        <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}" class="inline" onsubmit="return confirm('Delete brand?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-xs">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

