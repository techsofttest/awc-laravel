@extends('admin.layouts.app')

@section('title', 'Order ' . $order->order_number . ' | AWC Admin')
@section('heading', 'Order Details: ' . $order->order_number)

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Top Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-600 hover:text-[#25282A] transition">
                <span>&larr;</span>
                <span>Back to Orders</span>
            </a>
            <span class="text-gray-300">|</span>
            <span class="font-mono text-xs bg-white border border-gray-200 px-2.5 py-1 rounded text-gray-600">TXN: {{ $order->transaction_id }}</span>
        </div>

        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="flex items-center gap-2">
            @csrf
            @method('PUT')
            <select name="status" class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium">
                @foreach(['Confirmed', 'Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'] as $st)
                    <option value="{{ $st }}" @selected($order->status === $st)>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-[#E46A2A] hover:bg-[#C95720] text-white px-4 py-1.5 rounded-md text-xs font-medium transition">
                Update Status
            </button>
        </form>
    </div>

    <div class="grid lg:grid-cols-3 gap-6 items-start">
        <!-- Main Column: Ordered Products -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60 flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-[#25282A]">Ordered Products ({{ $order->items->count() }})</h2>
                    <span class="text-xs text-gray-500">{{ $order->created_at?->format('M d, Y h:i A') }}</span>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach($order->items as $item)
                        <div class="p-5 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-4 min-w-0">
                                @php
                                    $itemPrimary = $item->product?->image ?: $item->product_image;
                                    $itemFallback = $item->product?->image_url;
                                    $itemImg = $itemPrimary ?: $itemFallback;
                                @endphp
                                @if($itemImg)
                                    <img src="{{ $itemImg }}"
                                         alt="{{ $item->product_name }}"
                                         @if($itemFallback && $itemFallback !== $itemImg)
                                             onerror="if(!this.dataset.fb){this.dataset.fb='1';this.src='{{ $itemFallback }}';}"
                                         @endif
                                         class="h-14 w-16 object-cover rounded border border-gray-200 bg-gray-50 shrink-0">
                                @endif
                                <div class="min-w-0">
                                    <p class="font-medium text-sm text-[#25282A]">{{ $item->product_name }}</p>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        @if($item->product_code)
                                            SKU: <span class="font-mono">{{ $item->product_code }}</span> &bull;
                                        @endif
                                        Unit Price: ${{ number_format($item->unit_price, 2) }} &times; {{ $item->quantity }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-sm font-semibold text-[#25282A] shrink-0">
                                ${{ number_format($item->line_total, 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="bg-gray-50/70 px-6 py-4 border-t border-gray-100 space-y-1.5 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Shipping ({{ $order->shipping_method === 'express' ? 'Expedited Dedicated Carrier' : 'Standard Industrial Freight' }})</span>
                        <span>${{ number_format($order->shipping_fee, 2) }}</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-gray-200 font-bold text-base text-[#25282A]">
                        <span>Total Amount</span>
                        <span class="text-[#E46A2A]">${{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Column: Payment & Delivery Address -->
        <div class="space-y-6">
            <!-- Payment & Transaction -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                    <h2 class="text-sm font-semibold text-[#25282A]">Payment &amp; Transaction</h2>
                </div>
                <div class="p-6 space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Order Number</span>
                        <span class="font-mono font-semibold">{{ $order->order_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Transaction ID</span>
                        <span class="font-mono font-semibold">{{ $order->transaction_id }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Status</span>
                        <span class="font-semibold text-[#E46A2A]">{{ $order->status }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Payment Mode</span>
                        <span class="uppercase font-medium">
                            {{ $order->payment_method === 'po' ? 'Purchase Order' : ($order->payment_method === 'wire' ? 'Wire Transfer' : 'Corporate Card') }}
                        </span>
                    </div>
                    @if($order->po_number)
                        <div class="flex justify-between">
                            <span class="text-gray-500">PO Number</span>
                            <span class="font-mono">{{ $order->po_number }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Customer & Delivery Address -->
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/60">
                    <h2 class="text-sm font-semibold text-[#25282A]">Customer &amp; Delivery Address</h2>
                </div>
                <div class="p-6 space-y-2.5 text-sm text-gray-700">
                    <p class="font-semibold text-[#25282A]">{{ $order->contact_name }}</p>
                    @if($order->company)
                        <p class="text-xs text-gray-600">Company: <span class="font-medium text-[#25282A]">{{ $order->company }}</span></p>
                    @endif
                    @if($order->tax_id)
                        <p class="text-xs text-gray-600">Tax ID / VAT: <span class="font-mono">{{ $order->tax_id }}</span></p>
                    @endif
                    <p class="text-xs text-gray-600">Email: {{ $order->email }}</p>
                    <p class="text-xs text-gray-600">Phone: {{ $order->phone }}</p>

                    <div class="pt-3 mt-3 border-t border-gray-100 text-xs leading-5 text-[#25282A]">
                        <p class="font-semibold uppercase tracking-wider text-gray-500 mb-1">Shipping Address</p>
                        <p>{{ $order->address }}</p>
                        @if($order->address_line2)
                            <p>{{ $order->address_line2 }}</p>
                        @endif
                        <p>{{ $order->city }}{{ $order->state ? ', ' . $order->state : '' }} {{ $order->postal_code }}</p>
                        <p>{{ $order->country }}</p>
                    </div>

                    @if($order->delivery_notes)
                        <div class="pt-3 mt-3 border-t border-gray-100 text-xs">
                            <p class="font-semibold uppercase tracking-wider text-gray-500 mb-1">Delivery Notes</p>
                            <p class="text-gray-600">{{ $order->delivery_notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

