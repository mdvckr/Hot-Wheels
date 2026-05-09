<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        return view('shop');
    }

    public function show($slug)
    {
        // Sample product data - replace with database query later
        $product = [
            'name' => 'NISSAN SKYLINE GT-R (R34)',
            'slug' => $slug,
            'price' => 79000,
            'stock' => 'In Stock',
            'description' => 'The legend returns! Nissan Skyline GT-R (R34) in stunning detail. A must-have for every collector.',
            'images' => [
                '/images/products/skyline.png',
                '/images/products/skyline-2.png',
                '/images/products/skyline-3.png',
                '/images/products/skyline-4.png',
            ],
        ];

        return view('product-detail', compact('product'));
    }

    public function categories()
    {
        return view('shop');
    }

    public function newArrival()
    {
        return view('shop', ['filter' => 'new']);
    }

    public function cart()
    {
        $cart = session()->get('cart', []);
        
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        $shipping = 15000;
        $total = count($cart) > 0 ? $subtotal + $shipping : 0;

        return view('cart', compact('cart', 'subtotal', 'shipping', 'total'));
    }
}
