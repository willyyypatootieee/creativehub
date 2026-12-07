<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private CatalogService $catalog) {}

    public function show(int $id): View
    {
        abort_unless($user = $this->catalog->findUser($id), 404);

        return view('users.show', compact('user'));
    }

    public function index(): View
    {
        return view('users.index', ['people' => $this->catalog->people()]);
    }
}
