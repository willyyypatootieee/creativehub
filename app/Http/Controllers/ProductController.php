<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();
        $specialty = $request->string('specialty')->toString();
        $search = $request->string('search')->trim()->limit(100, '')->toString();
        $sort = $request->string('sort', 'popular')->toString();
        $budget = $request->integer('budget');
        $legacyCategories = Listing::published()->whereNotNull('legacy_service_id')
            ->distinct()->orderBy('category')->pluck('category')->all();
        $categories = array_values(array_unique([...Listing::CATEGORIES, ...$legacyCategories]));

        $query = Listing::published()
            ->with('freelancer')
            ->withAvg('reviews', 'rating')
            ->withCount(['reviews', 'orders as completed_orders_count' => fn (Builder $orders) => $orders->paid()->where('work_status', 'completed')])
            ->when(in_array($category, $categories, true), fn (Builder $listings) => $listings->where('category', $category))
            ->when($specialty !== '', fn (Builder $listings) => $listings->where('specialty', $specialty))
            ->when($budget > 0, fn (Builder $listings) => $listings->where('price', '<=', $budget))
            ->when($search !== '', function (Builder $listings) use ($search): void {
                $listings->where(function (Builder $matches) use ($search): void {
                    $matches->whereLike('title', "%{$search}%")
                        ->orWhereLike('description', "%{$search}%")
                        ->orWhereHas('freelancer', fn (Builder $freelancer) => $freelancer->whereLike('name', "%{$search}%"));
                });
            });

        match ($sort) {
            'low' => $query->orderBy('price'),
            'high' => $query->orderByDesc('price'),
            'rating' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('reviews_count'),
            'newest' => $query->latest(),
            default => $query->orderByDesc('completed_orders_count'),
        };

        $savedListingIds = $request->user()?->hasRole('buyer')
            ? $request->user()->savedListings()->pluck('listings.id')->all()
            : [];

        return view('products.index', [
            'listings' => $query->orderByDesc('id')->paginate(12)->withQueryString(),
            'categories' => $categories,
            'specialties' => Listing::IMAGE_SPECIALTIES,
            'category' => $category,
            'specialty' => $specialty,
            'budget' => $budget,
            'search' => $search,
            'sort' => $sort,
            'savedListingIds' => $savedListingIds,
        ]);
    }

    public function show(Listing $product): View
    {
        abort_unless($product->status === 'published', 404);

        $product->load('freelancer')->loadAvg('reviews', 'rating');

        return view('products.show', [
            'listing' => $product,
            'reviews' => $product->reviews()->latest()->paginate(8),
        ]);
    }
}
