@extends('admin.layouts.app')

@section('title', 'Orders | AWC Admin')
@section('heading', 'Customer Orders')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <form method="GET" class="flex flex-wrap items-center gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search order #, TXN ID, customer, email..."
               class="rounded border border-gray-300 bg-white px-3 py-2 text-sm w-72 focus:border-[#E46A2A] focus:outline-none">
        <select name="status" class="rounded border border-gray-300 bg-white px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            @foreach(['Confirmed', 'Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-[#25282A] text-white px-4 py-2 rounded text-sm">Filter</button>
        @if(request('search') || request('status'))
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-gray-500 hover:underline px-2">Clear</a>
        @endif
    </form>

    <span class="text-xs text-gray-500">Total orders: <strong class="text-[#25282A]">{{ $orders->total() }}</strong></span>
</div>

<div class="bg-white rounded-md border border-gray-200 overflow-hidden">
    @if($orders->isEmpty())
        <div class="p-10 text-center text-sm text-gray-500">
            No orders placed yet.
        </div>
    @else
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500 border-b">
                <tr>
                    <th class="px-6 py-3">Order # / TXN ID</th>
                    <th class="px-6 py-3">Customer</th>
                    <th class="px-6 py-3">Items</th>
                    <th class="px-6 py-3">Total</th>
                    <th class="px-6 py-3">Payment</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Date</th>
                    <th class="px-6 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($orders as $order)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="font-mono text-xs font-semibold text-[#25282A]">{{ $order->order_number }}</div>
                            <div class="font-mono text-[11px] text-gray-500">{{ $order->transaction_id }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-[#25282A]">{{ $order->contact_name }}</div>
                            <div class="text-xs text-gray-500">{{ $order->company ?: $order->email }}</div>
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-600">{{ $order->items_count }} item(s)</td>
                        <td class="px-6 py-4 font-semibold text-[#E46A2A]">${{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-6 py-4 uppercase text-xs font-medium text-gray-600">{{ $order->payment_method }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-0.5 rounded text-xs font-medium {{ $order->status === 'Cancelled' ? 'bg-red-100 text-red-700' : ($order->status === 'Delivered' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-50 text-amber-800') }}">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-500">{{ $order->created_at?->format('M d, Y H:i') }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-[#E46A2A] hover:underline font-medium text-xs">View Details</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="mt-4">{{ $orders->links() }}</div>
@endsection

