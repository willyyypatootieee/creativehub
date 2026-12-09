<?php

namespace App\Models;

use Database\Factories\ListingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['freelancer_id', 'title', 'description', 'category', 'specialty', 'price', 'delivery_days', 'image_url', 'status'])]
class Listing extends Model
{
    /** @use HasFactory<ListingFactory> */
    use HasFactory;

    public const CATEGORIES = ['Image Editing', 'Graphics & Design', 'Video & Animation', 'Social Media', 'Writing & Translation', 'Programming & Tech', 'Photography', 'Digital Marketing'];

    public const IMAGE_SPECIALTIES = ['Edit Foto Produk', 'Manipulasi Gambar', 'Retouch Potret', 'Restorasi Foto', 'Mockup'];

    public function freelancer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }

    protected function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }
}
