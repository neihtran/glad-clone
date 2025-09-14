<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller {
    public function index() {
        $categories = Category::select('id','name','slug')->get();
        $bestSellers = Product::with('images')->where('is_featured',true)->latest()->take(12)->get();
        return view('welcome', compact('categories','bestSellers'));
    }
}

