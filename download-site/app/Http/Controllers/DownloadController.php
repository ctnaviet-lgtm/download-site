<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Download;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function index(Request $request)
    {
        $query = Download::where('is_active', true)->with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('developer', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $downloads = $query->latest()->paginate(12);
        $categories = Category::withCount('downloads')->orderBy('order')->get();

        return view('downloads.index', compact('downloads', 'categories'));
    }

    public function show(Download $download)
    {
        $download->increment('views_count');
        $download->load('category');
        
        $related = Download::where('category_id', $download->category_id)
            ->where('id', '!=', $download->id)
            ->where('is_active', true)
            ->take(4)->get();

        return view('downloads.show', compact('download', 'related'));
    }

    public function download(Download $download)
    {
        $download->increment('downloads_count');

        if ($download->download_link) {
            return redirect($download->download_link);
        }

        $path = storage_path('app/' . $download->file_path);
        if (!file_exists($path)) {
            abort(404);
        }

        return response()->download($path, $download->file_name);
    }

    public function category(Category $category)
    {
        $downloads = Download::where('category_id', $category->id)
            ->where('is_active', true)->latest()->paginate(12);
        $categories = Category::withCount('downloads')->orderBy('order')->get();

        return view('downloads.index', compact('downloads', 'categories', 'category'));
    }
}
