<?php
namespace App\Http\Controllers;
use App\Services\CatalogService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    private CatalogService $catalog;

    public function __construct(CatalogService $catalog)
    {
        $this->catalog = $catalog;
    }

    public function index(Request $request): View
    {
        $search = $request->query('search');
        $category = $request->query('category');
        $sort = $request->query('sort');

        return view('products.index', [
            'products' => $this->catalog->filterProducts($search, $category, $sort),
            'categories' => $this->catalog->categories(),
            'search' => $search,
            'selectedCategory' => $category,
            'sort' => $sort,
        ]);
    }

    public function show(int $id): View
    {
        $product = $this->catalog->findProduct($id);

        abort_unless($product, 404);

        return view('products.show', [
            'id' => $id,
            'product' => $product,
        ]);
    }
}
