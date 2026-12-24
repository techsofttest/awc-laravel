<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'transaction_id',
        'user_id',
        'status',
        'payment_method',
        'shipping_method',
        'subtotal',
        'shipping_fee',
        'total_amount',
        'company',
        'tax_id',
        'po_number',
        'contact_name',
        'email',
        'phone',
        'address',
        'address_line2',
        'city',
        'state',
        'postal_code',
        'country',
        'delivery_notes',
    ];

    protected $casts = [
        'subtotal' => 'float',
        'shipping_fee' => 'float',
        'total_amount' => 'float',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

