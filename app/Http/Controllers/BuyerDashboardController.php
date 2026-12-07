<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class BuyerDashboardController extends Controller
{
    public function dashboard(): View
    {
        return view('buyer.dashboard');
    }
}
