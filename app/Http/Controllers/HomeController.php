<?php

namespace App\Http\Controllers;

use App\Contracts\DataStore;
use App\Support\Fmt;

class HomeController extends Controller
{
    public function __construct(private DataStore $db) {}

    public function index()
    {
        $products = $this->db->all('products');

        $categories = collect($this->db->all('categories'))
            ->map(function ($c) {
                $c['name'] = $c['name'] ?? $c['nama'] ?? '-';
                $c['nama'] = $c['nama'] ?? $c['name'];
                $c['sort_order'] = (int) ($c['sort_order'] ?? $c['urutan'] ?? 0);
                $c['urutan'] = (int) ($c['urutan'] ?? $c['sort_order'] ?? 0);
                return $c;
            })
            ->sortBy('sort_order')
            ->values()
            ->all();

        $catById = collect($categories)->keyBy('id');

        $store = $this->db->all('stores')[0] ?? null;

        return view('home', [
            'products'   => $products,
            'categories' => $categories,
            'catById'    => $catById,
            'store'      => $store,
        ]);
    }

    public function product($id)
    {
        $product = $this->db->find('products', $id);
        if (! $product) abort(404);

        $categories = collect($this->db->all('categories'))
            ->map(function ($c) {
                $c['name'] = $c['name'] ?? $c['nama'] ?? '-';
                $c['nama'] = $c['nama'] ?? $c['name'];
                return $c;
            })
            ->keyBy('id');

        $catId = $product['category_id'] ?? null;
        $category = $catId ? ($categories[$catId] ?? null) : null;

        $related = collect($this->db->all('products'))
            ->filter(fn($p) => ($p['category_id'] ?? null) === $catId && ($p['id'] ?? '') !== $id)
            ->take(4)
            ->values()
            ->all();

        return view('product', [
            'product'  => $product,
            'category' => $category,
            'related'  => $related,
            'catById'  => $categories,
        ]);
    }
}