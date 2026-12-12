<?php

namespace App\Http\Controllers;

use App\Product;

class WelcomePageController extends Controller
{
    public function index()
    {
        $randomProducts = Product::inRandomOrder()->take(9)->get();

        $products = $randomProducts->take(6);
        $hotProducts = $randomProducts->slice(6, 3);

        return view('welcome')->with([
            'products' => $products,
            'hotProducts' => $hotProducts
        ]);
    }
}
