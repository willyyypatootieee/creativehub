<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceOrder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->string('filter')->toString();
        $orders = ServiceOrder::query()->with(['buyer', 'freelancer'])->latest();

        match ($filter) {
            'disputed' => $orders->where('work_status', 'disputed'),
            'payouts' => $orders->paid()->whereNotNull('freelancer_id')->where('work_status', 'completed')->where('payout_status', 'held'),
            'failed' => $orders->failed(),
            default => null,
        };

        return view('admin.dashboard', ['orders' => $orders->paginate(20)->withQueryString(), 'filter' => $filter]);
    }
}
