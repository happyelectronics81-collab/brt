<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(): never
    {
        $filters = [
            'q'         => trim((string) Request::query('q', '')),
            'category'  => trim((string) Request::query('category', '')),
            'min_price' => Request::query('min_price'),
            'max_price' => Request::query('max_price'),
            'sort'      => Request::query('sort', 'popular'),
        ];
        $page = max(1, (int) Request::query('page', 1));
        $pm = new Product();
        [$rows, $total] = $pm->search($filters, $page, 12);

        $categories = (new Category())->all('name ASC');

        $this->view('site/products', [
            'products'    => $rows,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => 12,
            'filters'     => $filters,
            'categories'  => $categories,
        ]);
    }

    public function show(string $slug): never
    {
        $pm = new Product();
        $product = $pm->findBySlug($slug);
        if (!$product || $product['status'] !== 'active') {
            Response::abort(404);
        }
        $related = $pm->related((int) $product['id'], $product['category_id'] ? (int) $product['category_id'] : null, 4);

        $this->view('site/product_detail', [
            'product' => $product,
            'related' => $related,
        ]);
    }
}
