@extends('admin.layouts.app')

@section('title', 'RFQ Inquiries | AWC Admin')
@section('heading', 'RFQ & Contact Inquiries')

@section('content')
<div class="bg-white rounded-md border border-gray-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b">
            <tr>
                <th class="px-6 py-3">Contact</th>
                <th class="px-6 py-3">Product / Subject</th>
                <th class="px-6 py-3">Message</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($inquiries as $inquiry)
                <tr>
                    <td class="px-6 py-4">
                        <div class="font-medium">{{ $inquiry->name }}</div>
                        <div class="text-xs text-gray-500">{{ $inquiry->email }} {{ $inquiry->phone ? '• ' . $inquiry->phone : '' }}</div>
                        @if($inquiry->company)<div class="text-xs text-gray-400">{{ $inquiry->company }}</div>@endif
                    </td>
                    <td class="px-6 py-4 text-xs">
                        @if($inquiry->product_code)<span class="font-mono bg-gray-100 px-1.5 py-0.5 rounded">{{ $inquiry->product_code }}</span>@endif
                        <div class="mt-1">{{ $inquiry->subject }}</div>
                    </td>
                    <td class="px-6 py-4 text-xs text-gray-600 max-w-xs">{{ $inquiry->message }}</td>
                    <td class="px-6 py-4">
                        <form method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}" class="flex items-center gap-2">
                            @csrf @method('PUT')
                            <select name="status" onchange="this.form.submit()" class="rounded border border-gray-300 text-xs px-2 py-1">
                                <option value="new" @selected($inquiry->status === 'new')>New</option>
                                <option value="in_progress" @selected($inquiry->status === 'in_progress')>In Progress</option>
                                <option value="resolved" @selected($inquiry->status === 'resolved')>Resolved</option>
                            </select>
                        </form>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" onsubmit="return confirm('Delete inquiry?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-xs">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">No inquiries yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $inquiries->links() }}</div>
@endsection

