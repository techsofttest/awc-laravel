@extends('admin.layouts.app')

@section('title', 'Lifecycle Services | AWC Admin')
@section('heading', 'Lifecycle Services')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Add Service Card -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <h2 class="text-base font-semibold text-[#25282A] mb-4">Add New Service</h2>
        <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data" class="grid sm:grid-cols-6 gap-3">
            @csrf
            <input type="text" name="number" placeholder="05" required class="rounded-md border border-gray-300 px-3 py-2 text-sm font-mono focus:border-[#E46A2A] focus:outline-none">
            <input type="text" name="title" placeholder="Service title" required class="sm:col-span-2 rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
            <input type="text" name="description" placeholder="Short description" class="sm:col-span-2 rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
            <button type="submit" class="bg-[#E46A2A] hover:bg-[#C95720] text-white px-4 py-2 rounded-md text-sm font-medium transition">+ Add Service</button>

            <div class="sm:col-span-3">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Service Image</label>
                <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-gray-600 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border file:border-gray-300 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-50">
            </div>
            <div class="sm:col-span-3">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Or Image Link (Fallback)</label>
                <input type="text" name="image_url" placeholder="https://... or /banner/b1.png" class="w-full rounded-md border border-gray-300 px-3 py-2 text-xs focus:border-[#E46A2A] focus:outline-none">
            </div>
        </form>
    </div>

    <!-- Services List -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-[#25282A]">All Lifecycle Services ({{ $services->count() }})</h2>
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($services as $service)
                <div class="p-4 sm:px-6 flex items-start justify-between gap-4 hover:bg-gray-50/50">
                    <div class="flex items-start gap-4">
                        @php $srvImg = $service->image ?: $service->image_url; @endphp
                        @if($srvImg)
                            <img src="{{ $srvImg }}" alt="{{ $service->title }}" class="h-12 w-16 object-cover rounded border border-gray-200 shrink-0">
                        @endif
                        <div>
                            <p class="font-medium text-sm text-[#25282A]">
                                <span class="text-[#E46A2A] font-mono mr-2">{{ $service->number }}</span>{{ $service->title }}
                                @if(!$service->is_active)
                                    <span class="ml-2 text-[10px] uppercase bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded">Hidden</span>
                                @endif
                            </p>
                            @if($service->description)
                                <p class="text-xs text-gray-500 mt-1">{{ $service->description }}</p>
                            @endif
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
            @empty
                <div class="p-8 text-center text-sm text-gray-500">No services added yet.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

