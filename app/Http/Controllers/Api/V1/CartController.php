<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use App\Models\UserToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (! $user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }

        return response()->json([
            'status' => 'success',
            'data' => $this->formatCart($user),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (! $user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }

        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
            'selected' => ['nullable', 'boolean'],
        ]);

        $qty = (int) ($data['quantity'] ?? 1);
        $selected = array_key_exists('selected', $data) ? (bool) $data['selected'] : true;

        $existing = CartItem::where('user_id', $user->id)
            ->where('product_id', $data['product_id'])
            ->first();

        if ($existing) {
            $existing->update([
                'quantity' => $existing->quantity + $qty,
                'selected' => $selected,
            ]);
        } else {
            CartItem::create([
                'user_id' => $user->id,
                'product_id' => $data['product_id'],
                'quantity' => $qty,
                'selected' => $selected,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => $this->formatCart($user),
        ]);
    }

    public function merge(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (! $user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }

        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*.product_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
            'items.*.selected' => ['nullable', 'boolean'],
        ]);

        $validProductIds = Product::whereIn(
            'id',
            collect($data['items'])->pluck('product_id')->unique()->all()
        )->where('is_active', true)->pluck('id')->all();

        foreach ($data['items'] as $item) {
            $productId = (int) $item['product_id'];
            if (! in_array($productId, $validProductIds, true)) {
                continue;
            }

            $qty = (int) $item['quantity'];
            $selected = array_key_exists('selected', $item) ? (bool) $item['selected'] : true;

            $existing = CartItem::where('user_id', $user->id)
                ->where('product_id', $productId)
                ->first();

            if ($existing) {
                $existing->update([
                    'quantity' => $existing->quantity + $qty,
                    'selected' => $selected,
                ]);
            } else {
                CartItem::create([
                    'user_id' => $user->id,
                    'product_id' => $productId,
                    'quantity' => $qty,
                    'selected' => $selected,
                ]);
            }
        }

        return response()->json([
            'status' => 'success',
            'data' => $this->formatCart($user),
        ]);
    }

    public function update(Request $request, int $productId): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (! $user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }

        $data = $request->validate([
            'quantity' => ['sometimes', 'integer', 'min:1', 'max:999'],
            'selected' => ['sometimes', 'boolean'],
        ]);

        $item = CartItem::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($item) {
            $item->update($data);
        }

        return response()->json([
            'status' => 'success',
            'data' => $this->formatCart($user),
        ]);
    }

    public function selectAll(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (! $user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }

        $data = $request->validate([
            'selected' => ['required', 'boolean'],
        ]);

        CartItem::where('user_id', $user->id)->update(['selected' => $data['selected']]);

        return response()->json([
            'status' => 'success',
            'data' => $this->formatCart($user),
        ]);
    }

    public function destroy(Request $request, int $productId): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (! $user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }

        CartItem::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->delete();

        return response()->json([
            'status' => 'success',
            'data' => $this->formatCart($user),
        ]);
    }

    public function clear(Request $request): JsonResponse
    {
        $user = $this->resolveUser($request);
        if (! $user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }

        CartItem::where('user_id', $user->id)->delete();

        return response()->json([
            'status' => 'success',
            'data' => [],
        ]);
    }

    private function formatCart(User $user): array
    {
        return CartItem::with(['product.category:id,name,slug,matching_category', 'product.brand:id,name,slug'])
            ->where('user_id', $user->id)
            ->whereHas('product', fn ($q) => $q->where('is_active', true))
            ->orderBy('id')
            ->get()
            ->map(fn (CartItem $item) => [
                'product' => $item->product,
                'quantity' => $item->quantity,
                'selected' => $item->selected,
            ])
            ->values()
            ->all();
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

        if (! $record || ! $record->user) {
            return null;
        }

        $record->update(['last_used_at' => now()]);

        return $record->user;
    }
}

