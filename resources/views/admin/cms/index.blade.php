@extends('admin.layouts.app')

@section('title', 'CMS Sections | AWC Admin')
@section('heading', 'Frontend CMS Sections')

@section('content')
<div class="bg-white rounded-md border border-gray-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b">
            <tr>
                <th class="px-6 py-3">Order</th>
                <th class="px-6 py-3">Section</th>
                <th class="px-6 py-3">Slug</th>
                <th class="px-6 py-3">Title</th>
                <th class="px-6 py-3 text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($sections as $section)
                <tr>
                    <td class="px-6 py-4 text-gray-500">{{ $section->sort_order }}</td>
                    <td class="px-6 py-4 font-medium">{{ $section->section_name }}</td>
                    <td class="px-6 py-4 font-mono text-xs text-gray-500">{{ $section->slug }}</td>
                    <td class="px-6 py-4 text-gray-700 max-w-md truncate">{{ $section->title }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.cms.edit', $section) }}" class="text-[#E46A2A] hover:underline font-medium">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

