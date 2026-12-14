<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\CategoryRepository;
use Illuminate\View\View;

class CatalogueController extends Controller
{
    public function __construct(private readonly CategoryRepository $categories) {}

    public function index(): View
    {
        return view('pages.catalogue', [
            'categories' => $this->categories->activeWithProductCount(),
            'category' => null,
        ]);
    }

    public function category(string $slug): View
    {
        $category = $this->categories->findActiveBySlug($slug);

        abort_if($category === null, 404);

        return view('pages.catalogue', [
            'categories' => $this->categories->activeWithProductCount(),
            'category' => $category,
        ]);
    }
}
