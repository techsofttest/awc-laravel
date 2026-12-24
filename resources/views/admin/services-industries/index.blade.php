@extends('admin.layouts.app')

@section('title', 'Services & Industries | AWC Admin')
@section('heading', 'Services & Industries')

@section('content')
<div class="grid lg:grid-cols-2 gap-6">
    <!-- Services -->
    <div class="bg-white rounded-md border border-gray-200 p-6">
        <h2 class="text-base font-semibold mb-4">Lifecycle Services</h2>
        <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data" class="grid grid-cols-3 gap-2 mb-5">
            @csrf
            <input type="text" name="number" placeholder="05" required class="rounded border border-gray-300 px-3 py-2 text-sm">
            <input type="text" name="title" placeholder="Service title" required class="col-span-2 rounded border border-gray-300 px-3 py-2 text-sm">
            <input type="text" name="description" placeholder="Short description" class="col-span-2 rounded border border-gray-300 px-3 py-2 text-sm">
            <button type="submit" class="bg-[#E46A2A] text-white px-3 py-2 rounded text-sm">+ Add</button>
            <div class="col-span-3">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Service Image</label>
                <input type="file" name="image_file" accept="image/*" class="w-full text-sm file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
            </div>
            <input type="text" name="image_url" placeholder="Or Image Link (Fallback) e.g. https://... or /banner/b1.png" class="col-span-3 rounded border border-gray-300 px-3 py-2 text-xs">
        </form>

        <div class="divide-y divide-gray-100">
            @foreach($services as $service)
                <div class="py-3 flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        @php $srvImg = $service->image ?: $service->image_url; @endphp
                        @if($srvImg)
                            <img src="{{ $srvImg }}" alt="{{ $service->title }}" class="h-10 w-14 object-cover rounded border border-gray-200 shrink-0">
                        @endif
                        <div>
                            <p class="font-medium text-sm">
                                <span class="text-[#E46A2A] font-mono mr-2">{{ $service->number }}</span>{{ $service->title }}
                                @if(!$service->is_active)
                                    <span class="ml-2 text-[10px] uppercase bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded">Hidden</span>
                                @endif
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $service->description }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <a href="{{ route('admin.services.edit', $service) }}" class="text-xs text-[#E46A2A] hover:underline font-medium">Edit</a>
                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Delete service?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline">Delete</button>
                        </form>
                    </div>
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
            <input type="text" name="recommended_equipment" placeholder="Key systems (e.g. Electric Chain Hoists & Jib Cranes)" class="col-span-3 rounded border border-gray-300 px-3 py-2 text-sm">
            <div class="col-span-3">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Industry Image</label>
                <input type="file" name="image_file" accept="image/*" class="w-full text-sm file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
            </div>
            <input type="text" name="image_url" placeholder="Or Image Link (Fallback) e.g. https://..." class="col-span-3 rounded border border-gray-300 px-3 py-2 text-xs">
        </form>

        <div class="divide-y divide-gray-100">
            @foreach($industries as $industry)
                <div class="py-3 flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        @php $indImg = $industry->image ?: $industry->image_url; @endphp
                        @if($indImg)
                            <img src="{{ $indImg }}" alt="{{ $industry->title }}" class="h-10 w-14 object-cover rounded border border-gray-200 shrink-0">
                        @endif
                        <div>
                            <p class="font-medium text-sm">
                                {{ $industry->title }}
                                @if(!$industry->is_active)
                                    <span class="ml-2 text-[10px] uppercase bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded">Hidden</span>
                                @endif
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $industry->description }}</p>
                            @if($industry->recommended_equipment)
                                <p class="text-[11px] text-gray-600 mt-0.5">Key systems: {{ $industry->recommended_equipment }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <a href="{{ route('admin.industries.edit', $industry) }}" class="text-xs text-[#E46A2A] hover:underline font-medium">Edit</a>
                        <form method="POST" action="{{ route('admin.industries.destroy', $industry) }}" onsubmit="return confirm('Delete industry?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
