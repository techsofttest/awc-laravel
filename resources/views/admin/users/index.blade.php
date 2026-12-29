@extends('admin.layouts.app')

@section('title', 'Users | AWC Admin')
@section('heading', 'Registered Users')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <form method="GET" class="flex flex-wrap items-center gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, email, company, or phone..."
               class="rounded border border-gray-300 bg-white px-3 py-2 text-sm w-72 focus:border-[#E46A2A] focus:outline-none">
        <button type="submit" class="bg-[#25282A] text-white px-4 py-2 rounded text-sm hover:bg-black transition">Search</button>
        @if(request('search'))
            <a href="{{ route('admin.users.index') }}" class="text-xs text-gray-500 hover:underline px-2">Clear</a>
        @endif
    </form>

    <span class="text-xs text-gray-500">Total customers: <strong class="text-[#25282A]">{{ $users->total() }}</strong></span>
</div>

<div class="bg-white rounded-md border border-gray-200 overflow-hidden">
    @if($users->isEmpty())
        <div class="p-10 text-center text-sm text-gray-500">
            No registered users found.
        </div>
    @else
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b">
                <tr>
                    <th class="px-6 py-3">User</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Company</th>
                    <th class="px-6 py-3">Phone</th>
                    <th class="px-6 py-3">Sign-in</th>
                    <th class="px-6 py-3">Joined</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($users as $user)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($user->avatar)
                                    <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="h-8 w-8 rounded-full object-cover border border-gray-200">
                                @else
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#25282A] text-[11px] font-semibold text-white">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </span>
                                @endif
                                <span class="font-medium text-[#25282A]">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $user->email ?: '—' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $user->company ?: '—' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $user->phone ?: '—' }}</td>
                        <td class="px-6 py-4">
                            @if($user->google_id)
                                <span class="px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700">Google</span>
                            @elseif(empty($user->email) || str_ends_with($user->email, '@users.awc.local'))
                                <span class="px-2 py-0.5 rounded text-xs font-medium bg-amber-50 text-amber-700">Mobile OTP</span>
                            @else
                                <span class="px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-700">Email</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-500">{{ $user->created_at?->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-right">
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Delete this user?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-xs">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="mt-4">{{ $users->links() }}</div>
@endsection

