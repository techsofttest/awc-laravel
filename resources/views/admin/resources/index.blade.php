@extends('admin.layouts.app')

@section('title', 'Safety Standards | AWC Admin')
@section('heading', 'Safety Standards & Resources')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-gray-600">
            Manage downloadable datasheets, compliance certificates, CAD files, manuals, and resource links shown on <span class="font-mono text-xs">/safety-standards</span>.
            <a href="{{ route('admin.cms.index') }}" class="text-[#E46A2A] hover:underline ml-1">Edit page header &amp; CTA in CMS Sections &rarr;</a>
        </p>
        <a href="{{ route('admin.resources.create') }}" class="bg-[#E46A2A] hover:bg-[#C95720] text-white px-4 py-2 rounded-md text-sm font-medium shadow-sm transition">
            + Add Resource
        </a>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold">Title</th>
                        <th class="px-5 py-3 text-left font-semibold">Category</th>
                        <th class="px-5 py-3 text-left font-semibold">Type / Meta</th>
                        <th class="px-5 py-3 text-left font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($resources as $resource)
                        <tr class="hover:bg-gray-50/60">
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-[#25282A]">{{ $resource->title }}</div>
                                @if($resource->description)
                                    <div class="text-xs text-gray-500 truncate max-w-md mt-0.5">{{ $resource->description }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-xs font-medium text-gray-700">
                                {{ $resource->category }}
                            </td>
                            <td class="px-5 py-3.5 text-xs text-gray-600">
                                <span class="uppercase font-mono text-[11px] bg-gray-100 px-2 py-0.5 rounded">{{ $resource->kind }}</span>
                                @if($resource->meta)
                                    <span class="ml-1.5">{{ $resource->meta }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $resource->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-600 border border-gray-200' }}">
                                    {{ $resource->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.resources.edit', $resource) }}" class="text-xs font-medium text-[#E46A2A] hover:underline mr-3">Edit</a>
                                <form method="POST" action="{{ route('admin.resources.destroy', $resource) }}" class="inline" onsubmit="return confirm('Delete this resource?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-500">
                                No standalone safety standards or resources added yet. Product datasheets and instructional videos also appear automatically on <span class="font-mono text-xs">/safety-standards</span>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

