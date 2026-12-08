<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('freelancer.dashboard');
    }

    public function messages(): View
    {
        return view('freelancer.messages');
    }

    public function listings(): View
    {
        return view('freelancer.listings');
    }

    public function reviews(): View
    {
        return view('freelancer.reviews');
    }

    public function settings(): View
    {
        return view('freelancer.settings');
    }
}
