<?php

namespace App\Models;

use Database\Factories\OrderActivityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['service_order_id', 'author_id', 'type', 'body', 'file_path', 'file_name'])]
class OrderActivity extends Model
{
    /** @use HasFactory<OrderActivityFactory> */
    use HasFactory;

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
