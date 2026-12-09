<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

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
        $this->save($request, new Listing(['freelancer_id' => $request->user()->id]));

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
        $this->save($request, $listing);

        return to_route('freelancer.listings')->with('success', 'Layanan diperbarui.');
    }

    private function save(Request $request, Listing $listing): void
    {
        $isImported = $listing->legacy_service_id !== null;
        $categories = Listing::CATEGORIES;
        if ($isImported) {
            $categories[] = $listing->category;
        }

        $fields = $request->validate([
            'title' => ['required', 'string', $isImported ? 'max:255' : 'max:120'],
            'description' => $isImported ? ['required', 'string'] : ['required', 'string', 'max:5000'],
            'category' => ['required', Rule::in($categories)],
            'specialty' => ['exclude_unless:category,Image Editing', 'nullable', Rule::in(Listing::IMAGE_SPECIALTIES)],
            'price' => ['required', 'integer', 'min:'.($isImported ? 1 : 1000), 'max:'.($isImported ? max($listing->price, 1000000000) : 1000000000)],
            'delivery_days' => ['required', 'integer', 'between:1,365'],
            'image_url' => ['nullable', 'max:2048', 'url:https'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published', 'paused'])],
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('listing-covers', 'public');
            if ($path === false) {
                throw ValidationException::withMessages(['image' => 'Gambar belum bisa disimpan. Coba lagi.']);
            }

            $fields['image_url'] = '/storage/'.$path;
        }

        unset($fields['image']);
        try {
            $previousUrl = DB::transaction(function () use ($listing, $fields): ?string {
                if ($listing->exists) {
                    $listing = Listing::query()->lockForUpdate()->findOrFail($listing->id);
                }

                $previousUrl = $listing->image_url;
                $listing->fill([
                    ...$fields,
                    'specialty' => $fields['specialty'] ?? null,
                    'image_url' => $fields['image_url'] ?? $previousUrl,
                ])->save();

                return $previousUrl !== $listing->image_url ? $previousUrl : null;
            });
        } catch (Throwable $exception) {
            if ($path !== null) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        if (str_starts_with($previousUrl ?? '', '/storage/listing-covers/')) {
            Storage::disk('public')->delete(substr($previousUrl, strlen('/storage/')));
        }
    }
}
