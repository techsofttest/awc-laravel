@extends('admin.layouts.app')

@section('title', 'Services & Industries | AWC Admin')
@section('heading', 'Services & Industries')

@section('content')
<div class="grid lg:grid-cols-2 gap-6">
    <!-- Services -->
    <div class="bg-white rounded-md border border-gray-200 p-6">
        <h2 class="text-base font-semibold mb-4">Lifecycle Services</h2>
        <form method="POST" action="{{ route('admin.services.store') }}" class="grid grid-cols-3 gap-2 mb-5">
            @csrf
            <input type="text" name="number" placeholder="05" required class="rounded border border-gray-300 px-3 py-2 text-sm">
            <input type="text" name="title" placeholder="Service title" required class="col-span-2 rounded border border-gray-300 px-3 py-2 text-sm">
            <input type="text" name="description" placeholder="Short description" class="col-span-2 rounded border border-gray-300 px-3 py-2 text-sm">
            <button type="submit" class="bg-[#E46A2A] text-white px-3 py-2 rounded text-sm">+ Add</button>
        </form>

        <div class="divide-y divide-gray-100">
            @foreach($services as $service)
                <div class="py-3 flex items-start justify-between gap-3">
                    <div>
                        <p class="font-medium text-sm"><span class="text-[#E46A2A] font-mono mr-2">{{ $service->number }}</span>{{ $service->title }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $service->description }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Delete service?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-600 hover:underline">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Industries -->
    <div class="bg-white rounded-md border border-gray-200 p-6">
        <h2 class="text-base font-semibold mb-4">Industries Served</h2>
        <form method="POST" action="{{ route('admin.industries.store') }}" enctype="multipart/form-data" class="grid grid-cols-3 gap-2 mb-5">
            @csrf
            <input type="text" name="title" placeholder="Industry title" required class="col-span-2 rounded border border-gray-300 px-3 py-2 text-sm">
            <button type="submit" class="bg-[#E46A2A] text-white px-3 py-2 rounded text-sm">+ Add</button>
            <input type="text" name="description" placeholder="Short description" class="col-span-3 rounded border border-gray-300 px-3 py-2 text-sm">
            <div class="col-span-3">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Industry Image</label>
                <input type="file" name="image_file" accept="image/*" class="w-full text-sm file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
            </div>
        </form>

        <div class="divide-y divide-gray-100">
            @foreach($industries as $industry)
                <div class="py-3 flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        @if($industry->image)
                            <img src="{{ $industry->image }}" alt="{{ $industry->title }}" class="h-10 w-10 object-cover rounded border border-gray-200 shrink-0">
                        @endif
                        <div>
                            <p class="font-medium text-sm">{{ $industry->title }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $industry->description }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.industries.destroy', $industry) }}" onsubmit="return confirm('Delete industry?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-600 hover:underline">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

