<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Download;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Download::where('is_featured', true)->where('is_active', true)
            ->with('category')->latest()->take(8)->get();
        
        $latest = Download::where('is_active', true)
            ->with('category')->latest()->take(12)->get();
        
        $categories = Category::withCount('downloads')->orderBy('order')->get();
        
        $stats = [
            'total_files' => Download::where('is_active', true)->count(),
            'total_downloads' => Download::where('is_active', true)->sum('downloads_count'),
            'total_views' => Download::where('is_active', true)->sum('views_count'),
            'total_categories' => Category::count(),
        ];
        
        return view('home', compact('featured', 'latest', 'categories', 'stats'));
    }
}
