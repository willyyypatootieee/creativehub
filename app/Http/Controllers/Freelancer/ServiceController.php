<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    // Menampilkan jasa milik freelancer
    public function index()
    {
        $services = Service::where('user_id', auth()->id())
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('freelancer.services.index', compact('services'));
    }

    // Form tambah jasa
    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('freelancer.services.create', compact('categories'));
    }

    // Menyimpan jasa baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $validated['user_id'] = auth()->id();
        $validated['slug'] = Str::slug($validated['title'])
            . '-' . Str::lower(Str::random(6));

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('services', 'public');
        }

        Service::create($validated);

        return redirect()
            ->route('freelancer.services.index')
            ->with('success', 'Jasa berhasil ditambahkan.');
    }

    // Form edit jasa
    public function edit(Service $service)
    {
        abort_unless($service->user_id === auth()->id(), 403);

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('freelancer.services.edit', compact('service', 'categories'));
    }

    // Memperbarui jasa
    public function update(Request $request, Service $service)
    {
        abort_unless($service->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($service->title !== $validated['title']) {
            $validated['slug'] = Str::slug($validated['title'])
                . '-' . Str::lower(Str::random(6));
        }

        if ($request->hasFile('image')) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }

            $validated['image'] = $request->file('image')
                ->store('services', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $service->update($validated);

        return redirect()
            ->route('freelancer.services.index')
            ->with('success', 'Jasa berhasil diperbarui.');
    }

    // Menghapus jasa
    public function destroy(Service $service)
    {
        abort_unless($service->user_id === auth()->id(), 403);

        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }

        $service->delete();

        return redirect()
            ->route('freelancer.services.index')
            ->with('success', 'Jasa berhasil dihapus.');
    }
}
