<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    public function index()
    {
        // ambil data product dari file lama
        $products = include base_path('data/products.php');

        return view('product', compact('products'));
    }
}