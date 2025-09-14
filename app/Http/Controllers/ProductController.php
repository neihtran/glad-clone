<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller {
    public function show(string $slug) {
        $product = Product::with(['images','variants','category'])->where('slug',$slug)->firstOrFail();
        $related = Product::with('images')->where('category_id',$product->category_id)
                   ->where('id','!=',$product->id)->take(8)->get();
        return view('product.show', compact('product','related'));
    }
}

