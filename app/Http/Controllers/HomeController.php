<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil data news dari file PHP lama
        $newsData = include base_path('data/news.php');

        return view('home', compact('newsData'));
    }
}