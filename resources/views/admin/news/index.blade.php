@extends('admin.layouts.app')

@section('title', 'News & Updates | AWC Admin')
@section('heading', 'News & Updates')

@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.news.create') }}" class="bg-[#E46A2A] hover:bg-[#C95720] text-white px-4 py-2 rounded text-sm font-medium">+ New Article</a>
</div>

<div class="bg-white rounded-md border border-gray-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b">
            <tr>
                <th class="px-6 py-3">Title</th>
                <th class="px-6 py-3">Category</th>
                <th class="px-6 py-3">Date</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($articles as $article)
                <tr>
                    <td class="px-6 py-4 font-medium">{{ $article->title }}</td>
                    <td class="px-6 py-4 text-xs">{{ $article->category }}</td>
                    <td class="px-6 py-4 text-xs text-gray-500">{{ $article->published_date }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-0.5 rounded text-xs {{ $article->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-600' }}">
                            {{ $article->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-3">
                        <a href="{{ route('admin.news.edit', $article) }}" class="text-[#E46A2A] hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.news.destroy', $article) }}" class="inline" onsubmit="return confirm('Delete article?')">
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

