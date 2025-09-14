<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
class CatalogController extends Controller {
    public function category(string $slug) {
        $category = Category::where('slug',$slug)->firstOrFail();
        $products = Product::with('images')->where('category_id',$category->id)
            ->latest()->paginate(12);
        return view('catalog.category', compact('category','products'));
    }
}

