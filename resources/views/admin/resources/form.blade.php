@extends('admin.layouts.app')

@section('title', ($resource->exists ? 'Edit Safety Standard' : 'Add Safety Standard') . ' | AWC Admin')
@section('heading', $resource->exists ? 'Edit Safety Standard: ' . $resource->title : 'Add Safety Standard / Resource')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.resources.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-[#25282A] transition">
            <span>&larr;</span>
            <span>Back to Safety Standards</span>
        </a>
    </div>

    <form method="POST"
          action="{{ $resource->exists ? route('admin.resources.update', $resource) : route('admin.resources.store') }}"
          enctype="multipart/form-data"
          class="space-y-6">
        @csrf
        @if($resource->exists)
            @method('PUT')
        @endif

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                <h2 class="text-sm font-semibold text-[#25282A]">Resource Details</h2>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Title *</label>
                    <input type="text" name="title" value="{{ old('title', $resource->title) }}" required
                           placeholder="e.g. ISO 9001 Quality Management Certificate"
                           class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                </div>

                <div class="grid sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Category *</label>
                        <input type="text" name="category" list="resource_categories" value="{{ old('category', $resource->category ?: 'Datasheets & CAD') }}" required
                               class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                        <datalist id="resource_categories">
                            <option value="Datasheets & CAD">
                            <option value="Compliance & Safety">
                            <option value="Manuals & Guides">
                            <option value="Brochures">
                            <option value="Instructional Videos">
                        </datalist>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Type *</label>
                        <select name="kind" class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm bg-white focus:border-[#E46A2A] focus:outline-none">
                            @php $kind = old('kind', $resource->kind ?: 'document'); @endphp
                            <option value="document" @selected($kind === 'document')>Document / Download</option>
                            <option value="video" @selected($kind === 'video')>Video</option>
                            <option value="link" @selected($kind === 'link')>External Link</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Meta Tag</label>
                        <input type="text" name="meta" value="{{ old('meta', $resource->meta) }}" placeholder="e.g. PDF • 2.1 MB"
                               class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Description</label>
                    <textarea name="description" rows="3" placeholder="Brief summary of this resource..."
                              class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">{{ old('description', $resource->description) }}</textarea>
                </div>

                <div class="grid sm:grid-cols-2 gap-4 pt-2 border-t border-gray-100">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Upload Document / File</label>
                        <input type="file" name="document_file" accept=".pdf,.dwg,.dxf,.step,.stp,.zip,.doc,.docx,.xls,.xlsx,.png,.jpg,.jpeg,.webp"
                               class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-gray-300 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-50 cursor-pointer">
                        @if($resource->file_path)
                            <p class="text-xs text-gray-500 mt-1.5">Current file: <a href="{{ $resource->file_path }}" target="_blank" class="text-[#E46A2A] hover:underline font-mono">{{ basename($resource->file_path) }}</a></p>
                        @endif
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">External URL (Fallback / Video Link)</label>
                        <input type="text" name="external_url" value="{{ old('external_url', $resource->external_url) }}" placeholder="https://..."
                               class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-xs font-mono focus:border-[#E46A2A] focus:outline-none">
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 gap-4 pt-2 border-t border-gray-100 items-center">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-gray-600 mb-1.5">Sort Order</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $resource->sort_order ?? 0) }}"
                               class="w-full rounded-md border border-gray-300 px-3.5 py-2 text-sm focus:border-[#E46A2A] focus:outline-none">
                    </div>
                    <label class="flex items-center gap-2.5 text-sm cursor-pointer pt-5">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $resource->is_active ?? true)) class="h-4 w-4 accent-[#E46A2A] rounded">
                        <span class="text-gray-700">Active on Storefront</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.resources.index') }}" class="px-4 py-2 rounded-md border border-gray-300 text-sm text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="bg-[#E46A2A] hover:bg-[#C95720] text-white px-5 py-2 rounded-md text-sm font-medium shadow-sm">
                {{ $resource->exists ? 'Save Resource' : 'Create Resource' }}
            </button>
        </div>
    </form>
</div>
@endsection

