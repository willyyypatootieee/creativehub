<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private CatalogService $catalog) {}

    public function index(): View
    {
        return view('products.index', ['products' => $this->catalog->products()]);
    }

    public function show(int $id): View
    {
        abort_unless($product = $this->catalog->findProduct($id), 404);

        return view('products.show', ['id' => $id, 'product' => $product]);
    }
}
