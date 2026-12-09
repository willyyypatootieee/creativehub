<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function index(Request $request): View
    {
        return view('freelancer.listings', [
            'listings' => Listing::query()->where('freelancer_id', $request->user()->id)->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('freelancer.listing-form', ['listing' => new Listing(['status' => 'draft'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Listing::create([...$this->fields($request), 'freelancer_id' => $request->user()->id]);

        return to_route('freelancer.listings')->with('success', 'Layanan disimpan.');
    }

    public function edit(Request $request, Listing $listing): View
    {
        abort_unless($listing->freelancer_id === $request->user()->id, 404);

        return view('freelancer.listing-form', compact('listing'));
    }

    public function update(Request $request, Listing $listing): RedirectResponse
    {
        abort_unless($listing->freelancer_id === $request->user()->id, 404);
        $fields = $this->fields($request);
        $listing->update([...$fields, 'image_url' => $fields['image_url'] ?? $listing->image_url]);

        return to_route('freelancer.listings')->with('success', 'Layanan diperbarui.');
    }

    private function fields(Request $request): array
    {
        $fields = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:5000'],
            'category' => ['required', Rule::in(Listing::CATEGORIES)],
            'specialty' => ['exclude_unless:category,Image Editing', 'nullable', Rule::in(Listing::IMAGE_SPECIALTIES)],
            'price' => ['required', 'integer', 'min:1000', 'max:1000000000'],
            'delivery_days' => ['required', 'integer', 'between:1,365'],
            'image_url' => ['nullable', 'max:2048', 'url:https'],
            'status' => ['required', Rule::in(['draft', 'published', 'paused'])],
        ]);

        return [...$fields, 'specialty' => $fields['specialty'] ?? null];
    }
}
