<?php

namespace App\Models;

use Database\Factories\ServiceOrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'buyer_id',
    'service_id',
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
    /** @use HasFactory<ServiceOrderFactory> */
    use HasFactory;

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    protected function scopePending(Builder $query): Builder
    {
        return $query->where('payment_status', 'pending');
    }

    protected function scopeFailed(Builder $query): Builder
    {
        return $query->where('payment_status', 'failed');
    }

    protected function scopePaid(Builder $query): Builder
    {
        return $query->where('payment_status', 'paid');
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
