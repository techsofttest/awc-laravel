<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\UserToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function myOrders(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (! $user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }

        $orders = Order::with(['items.product:id,image,image_url'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $orders,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'company' => ['nullable', 'string', 'max:150'],
            'tax_id' => ['nullable', 'string', 'max:80'],
            'po_number' => ['nullable', 'string', 'max:80'],
            'contact_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
            'address_line2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:40'],
            'country' => ['required', 'string', 'max:100'],
            'delivery_notes' => ['nullable', 'string', 'max:2000'],
            'shipping_method' => ['required', 'in:standard,express'],
            'payment_method' => ['required', 'in:po,wire,card'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $user = $this->resolveUser($request);

        $productIds = collect($data['items'])->pluck('product_id')->unique()->all();
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $subtotal = 0.0;
        $lineItems = [];

        foreach ($data['items'] as $row) {
            $product = $products->get($row['product_id']);
            if (! $product) {
                continue;
            }
            $unitPrice = $this->parsePrice($product->price);
            $qty = (int) $row['quantity'];
            $lineTotal = $unitPrice * $qty;
            $subtotal += $lineTotal;

            $lineItems[] = [
                'product_id' => $product->id,
                'product_name' => $product->full_name ?: $product->name,
                'product_code' => $product->code,
                'product_image' => $product->image ?: $product->image_url,
                'unit_price' => $unitPrice,
                'quantity' => $qty,
                'line_total' => $lineTotal,
            ];
        }

        if (empty($lineItems)) {
            return response()->json([
                'status' => 'error',
                'message' => 'No valid products found in order.',
            ], 422);
        }

        $feeKey = $data['shipping_method'] === 'express'
            ? 'shipping_express_fee'
            : 'shipping_standard_fee';
        $shippingFee = (float) (SiteSetting::where('key', $feeKey)->value('value') ?? 0);
        $totalAmount = $subtotal + $shippingFee;

        $order = DB::transaction(function () use ($data, $user, $subtotal, $shippingFee, $totalAmount, $lineItems) {
            $order = Order::create([
                'order_number' => 'AWC-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'transaction_id' => 'TXN-' . strtoupper(Str::random(12)),
                'user_id' => $user?->id,
                'status' => 'Confirmed',
                'payment_method' => $data['payment_method'],
                'shipping_method' => $data['shipping_method'],
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total_amount' => $totalAmount,
                'company' => $data['company'] ?? null,
                'tax_id' => $data['tax_id'] ?? null,
                'po_number' => $data['po_number'] ?? null,
                'contact_name' => $data['contact_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'address_line2' => $data['address_line2'] ?? null,
                'city' => $data['city'],
                'state' => $data['state'] ?? null,
                'postal_code' => $data['postal_code'],
                'country' => $data['country'],
                'delivery_notes' => $data['delivery_notes'] ?? null,
            ]);

            foreach ($lineItems as $item) {
                $order->items()->create($item);
            }

            if ($user) {
                CartItem::where('user_id', $user->id)
                    ->whereIn('product_id', collect($lineItems)->pluck('product_id')->all())
                    ->delete();

                if (empty(trim((string) $user->address)) && empty(trim((string) $user->city))) {
                    $user->update([
                        'address' => $data['address'],
                        'address_line2' => $data['address_line2'] ?? null,
                        'city' => $data['city'],
                        'state' => $data['state'] ?? null,
                        'postal_code' => $data['postal_code'],
                        'country' => $data['country'],
                        'company' => $user->company ?: ($data['company'] ?? null),
                        'phone' => $user->phone ?: $data['phone'],
                        'tax_id' => $user->tax_id ?: ($data['tax_id'] ?? null),
                    ]);
                }
            }

            return $order;
        });

        return response()->json([
            'status' => 'success',
            'data' => $order->load('items'),
        ], 201);
    }

    public function show(string $reference): JsonResponse
    {
        $order = Order::with(['items.product:id,image,image_url'])
            ->where('order_number', $reference)
            ->orWhere('transaction_id', $reference)
            ->firstOrFail();

        return response()->json([
            'status' => 'success',
            'data' => $order,
        ]);
    }

    private function parsePrice(?string $price): float
    {
        if (! $price) {
            return 0.0;
        }
        $clean = preg_replace('/[^0-9.]/', '', $price);

        return is_numeric($clean) ? (float) $clean : 0.0;
    }

    private function resolveUser(Request $request): ?User
    {
        $bearer = $request->bearerToken();
        if (! $bearer) {
            return null;
        }

        $record = UserToken::with('user')
            ->where('token', hash('sha256', $bearer))
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->first();

        return $record?->user;
    }
}

