<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Review;
use App\Models\ServiceOrder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $seller = $request->user();
        $orders = ServiceOrder::query()->whereBelongsTo($seller, 'freelancer')->paid();
        $listings = Listing::query()->whereBelongsTo($seller, 'freelancer');

        return view('freelancer.dashboard', [
            'publishedCount' => (clone $listings)->published()->count(),
            'activeCount' => (clone $orders)->whereIn('work_status', ['in_progress', 'delivered', 'revision_requested'])->count(),
            'completedCount' => (clone $orders)->where('work_status', 'completed')->count(),
            'orders' => $orders->latest()->take(5)->get(),
            'listings' => $listings->latest()->take(3)->get(),
        ]);
    }

    public function reviews(Request $request): View
    {
        return view('freelancer.reviews', [
            'reviews' => Review::query()->whereRelation('order', 'freelancer_id', $request->user()->id)->with('order')->latest()->paginate(20),
        ]);
    }

    public function settings(): View
    {
        return view('freelancer.settings');
    }
}
