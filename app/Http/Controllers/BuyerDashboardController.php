<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Review;
use App\Models\ServiceOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuyerDashboardController extends Controller
{
    public function dashboard(): View
    {
        $buyer = auth()->user();

        $orders = ServiceOrder::query()
            ->whereBelongsTo($buyer, 'buyer')
            ->latest()
            ->get();

        return view('buyer.dashboard', [
            'orders' => $orders,
            'totalOrders' => $orders->count(),
            'pendingOrders' => $orders->where('payment_status', 'pending')->count(),
            'failedOrders' => $orders->where('payment_status', 'failed')->count(),
            'paidOrders' => $orders->where('payment_status', 'paid')->count(),
            'savedListings' => $buyer->savedListings()->published()->with('freelancer')->latest('listing_user.created_at')->limit(3)->get(),
        ]);
    }

    public function listings(Request $request): View
    {
        return view('buyer.listings', [
            'listings' => $request->user()->savedListings()->published()->with('freelancer')->latest('listing_user.created_at')->paginate(20),
        ]);
    }

    public function saveListing(Request $request, Listing $listing): RedirectResponse
    {
        abort_unless($listing->status === 'published', 404);

        $request->user()->savedListings()->newPivotStatement()->insertOrIgnore([
            'user_id' => $request->user()->id,
            'listing_id' => $listing->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back();
    }

    public function removeListing(Request $request, Listing $listing): RedirectResponse
    {
        $request->user()->savedListings()->detach($listing->id);

        return back();
    }

    public function reviews(Request $request): View
    {
        $reviews = Review::query()->whereRelation('order', 'buyer_id', $request->user()->id);

        return view('buyer.reviews', [
            'reviews' => (clone $reviews)->with(['order.buyer', 'order.freelancer'])->latest()->paginate(20),
            'averageRating' => (float) ((clone $reviews)->avg('rating') ?? 0),
            'ratingCounts' => (clone $reviews)->selectRaw('rating, count(*) as total')->groupBy('rating')->pluck('total', 'rating'),
            'reviewCount' => (clone $reviews)->count(),
        ]);
    }

    public function settings(): View
    {
        return view('buyer.settings');
    }
}
