<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function show(int $id): View
    {
        $freelancer = User::query()->where('role', 'freelancer')->findOrFail($id);

        return view('users.show', [
            'freelancer' => $freelancer,
            'listings' => Listing::published()->whereBelongsTo($freelancer, 'freelancer')->withAvg('reviews', 'rating')->paginate(12),
            'reviews' => Review::query()->whereRelation('order', 'freelancer_id', $freelancer->id)->latest()->paginate(8, pageName: 'reviews'),
        ]);
    }

    public function index(): View
    {
        return view('users.index', ['people' => User::query()->where('role', 'freelancer')->orderBy('name')->paginate(24)]);
    }
}
