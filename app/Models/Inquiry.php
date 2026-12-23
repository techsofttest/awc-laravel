<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'company',
        'phone',
        'product_code',
        'subject',
        'message',
        'status',
        'admin_notes',
    ];
}

