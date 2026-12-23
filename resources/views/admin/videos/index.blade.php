@extends('admin.layouts.app')

@section('title', 'Instructional Videos | AWC Admin')
@section('heading', 'Instructional Videos')

@section('content')
<div class="bg-white rounded-md border border-gray-200 p-6 mb-6">
    <h2 class="text-sm font-semibold mb-4">Add YouTube Video</h2>
    <form method="POST" action="{{ route('admin.videos.store') }}" enctype="multipart/form-data" class="grid sm:grid-cols-6 gap-3 items-end">
        @csrf
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-gray-600 mb-1">Title *</label>
            <input type="text" name="title" required class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">YouTube ID *</label>
            <input type="text" name="youtube_id" placeholder="dQw4w9WgXcQ" required class="w-full rounded border border-gray-300 px-3 py-2 text-sm font-mono">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Duration *</label>
            <input type="text" name="duration" value="04:00" required class="w-full rounded border border-gray-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Thumbnail</label>
            <input type="file" name="thumbnail_file" accept="image/*" class="w-full text-xs file:mr-2 file:py-1.5 file:px-2 file:rounded file:border-0 file:text-xs file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
        </div>
        <button type="submit" class="bg-[#E46A2A] hover:bg-[#C95720] text-white px-4 py-2 rounded text-sm font-medium">+ Add Video</button>
    </form>
</div>

<div class="bg-white rounded-md border border-gray-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b">
            <tr>
                <th class="px-6 py-3">Title</th>
                <th class="px-6 py-3">YouTube ID</th>
                <th class="px-6 py-3">Duration</th>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($videos as $video)
                <tr>
                    <td class="px-6 py-3 font-medium">{{ $video->title }}</td>
                    <td class="px-6 py-3 font-mono text-xs">{{ $video->youtube_id }}</td>
                    <td class="px-6 py-3 text-xs">{{ $video->duration }}</td>
                    <td class="px-6 py-3 text-right">
                        <form method="POST" action="{{ route('admin.videos.destroy', $video) }}" class="inline" onsubmit="return confirm('Delete video?')">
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

