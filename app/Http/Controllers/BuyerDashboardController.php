<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BuyerDashboardController extends Controller
{
    public function dashboard(): View
    {
        return view('buyer.dashboard');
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
