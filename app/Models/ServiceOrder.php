<?php

namespace App\Models;

use Database\Factories\ServiceOrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'buyer_id',
    'catalog_product_id',
    'order_number',
    'service_name',
    'buyer_notes',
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
    'listing_id',
    'freelancer_id',
    'service_description',
    'delivery_days',
    'work_status',
    'payout_status',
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

    public function freelancer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(OrderActivity::class)->orderBy('id');
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(OrderActivity::class)->where('type', 'message');
    }

    protected function scopeChatFor(Builder $query, User $user): Builder
    {
        $participant = match ($user->role) {
            'buyer' => 'buyer_id',
            'freelancer' => 'freelancer_id',
            default => null,
        };

        return $participant === null
            ? $query->whereRaw('1 = 0')
            : $query->paid()->whereNotNull('freelancer_id')->where($participant, $user->id);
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
