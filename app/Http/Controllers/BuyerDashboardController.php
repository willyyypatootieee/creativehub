<?php

namespace App\Http\Controllers;

use App\Models\ServiceOrder;
use Illuminate\Http\RedirectResponse;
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

    public function listings(): RedirectResponse
    {
        return redirect()->route('buyer.dashboard', fragment: 'listings');
    }

    public function messages(): RedirectResponse
    {
        return redirect()->route('buyer.dashboard', fragment: 'messages');
    }

    public function reviews(): RedirectResponse
    {
        return redirect()->route('buyer.dashboard', fragment: 'reviews');
    }

    public function settings(): RedirectResponse
    {
        return redirect()->route('buyer.dashboard', fragment: 'settings');
    }
}
