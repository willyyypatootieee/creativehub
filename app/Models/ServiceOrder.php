<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'buyer_id',
    'catalog_product_id',
    'order_number',
    'service_name',
    'gross_amount',
    'platform_fee',
    'creator_amount',
    'payment_status',
    'midtrans_transaction_id',
    'payment_type',
    'snap_token',
    'snap_redirect_url',
    'paid_at',
    'cancelled_at',
    'midtrans_payload',
])]
#[Hidden(['snap_token'])]
class ServiceOrder extends Model
{
    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    protected function casts(): array
    {
        return [
            'midtrans_payload' => 'array',
            'paid_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }
}
