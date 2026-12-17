<?php

namespace App\Http\Controllers;

use App\Models\Product;

class CatalogController extends Controller
{
    public function show(Product $product)
    {
        // Produk nonaktif tidak boleh dilihat publik
        abort_if($product->status !== 'Aktif', 404);

        $related = Product::where('status', 'Aktif')
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(3)
            ->get();

        return view('catalog.show', compact('product', 'related'));
    }
}