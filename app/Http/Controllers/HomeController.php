<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->with(['activePackages'])
            ->orderBy('sort_order')
            ->get();
            
        return view('home', compact('categories'));
    }
}
