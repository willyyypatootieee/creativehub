<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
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
        ]);
    }

    public function listings(): View
    {
        return view('buyer.listings');
    }

    public function messages(): View
    {
        return view('buyer.messages');
    }

    public function reviews(): View
    {
        return view('buyer.reviews');
    }

    public function settings(): View
    {
        return view('buyer.settings');
    }
}
