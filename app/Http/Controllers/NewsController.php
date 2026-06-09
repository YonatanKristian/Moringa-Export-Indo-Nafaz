<?php

namespace App\Http\Controllers;

class NewsController extends Controller
{
    public function index()
    {
        $news = require base_path('data/news.php');
        return view('news', compact('news'));
    }

    public function show($id)
    {
        $news = require base_path('data/news.php');

        if (!isset($news[$id])) {
            abort(404);
        }

        return view('news-detail', [
            'item' => $news[$id],
            'id' => $id
        ]);
    }
}