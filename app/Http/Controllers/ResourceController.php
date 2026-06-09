<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function index()
    {
        return view('resource');
    }

    public function cultivation()
    {
        return view('cultivation');
    }

    public function planting()
    {
        return view('planting');
    }
}