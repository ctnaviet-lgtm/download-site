<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Download;
use App\Models\Category;
use App\Models\Article;

class AdminController extends Controller
{
    // Laravel 13: middleware handled via routes, not constructor

    public function dashboard()
    {
        $stats = [
            'total_downloads' => Download::sum('downloads_count'),
            'total_views' => Download::sum('views_count'),
            'total_files' => Download::count(),
            'total_categories' => Category::count(),
            'featured' => Download::where('is_featured', true)->count(),
        ];
        $recent = Download::with('category')->latest()->take(10)->get();
        return view('admin.dashboard', compact('stats', 'recent'));
    }

    // Categories
    public function categories()
    {
        $categories = Category::withCount('downloads')->orderBy('order')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function categoryCreate()
    {
        return view('admin.categories.create');
    }

    public function categoryStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'order' => 'nullable|integer',
        ]);
        Category::create($data);
        return redirect()->route('admin.categories')->with('success', 'Tạo danh mục thành công!');
    }

    public function categoryEdit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function categoryUpdate(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'order' => 'nullable|integer',
        ]);
        $category->update($data);
        return redirect()->route('admin.categories')->with('success', 'Cập nhật thành công!');
    }

    public function categoryDelete(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories')->with('success', 'Đã xóa danh mục!');
    }

    // Downloads
    public function downloads()
    {
        $downloads = Download::with('category')->latest()->get();
        $categories = Category::orderBy('order')->get();
        return view('admin.downloads.index', compact('downloads', 'categories'));
    }

    public function downloadCreate()
    {
        $categories = Category::orderBy('order')->get();
        return view('admin.downloads.create', compact('categories'));
    }

    public function downloadStore(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:downloads,slug',
            'description' => 'nullable|string',
            'version' => 'nullable|string|max:50',
            'developer' => 'nullable|string|max:255',
            'file_name' => 'nullable|string|max:255',
            'file_size' => 'nullable|integer',
            'download_link' => 'nullable|url',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('downloads', 'public');
            $data['file_path'] = $path;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);

        Download::create($data);
        return redirect()->route('admin.downloads')->with('success', 'Thêm file thành công!');
    }

    public function downloadEdit(Download $download)
    {
        $categories = Category::orderBy('order')->get();
        return view('admin.downloads.edit', compact('download', 'categories'));
    }

    public function downloadUpdate(Request $request, Download $download)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:downloads,slug,' . $download->id,
            'description' => 'nullable|string',
            'version' => 'nullable|string|max:50',
            'developer' => 'nullable|string|max:255',
            'file_name' => 'nullable|string|max:255',
            'file_size' => 'nullable|integer',
            'download_link' => 'nullable|url',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('downloads', 'public');
            $data['file_path'] = $path;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);

        $download->update($data);
        return redirect()->route('admin.downloads')->with('success', 'Cập nhật thành công!');
    }

    public function downloadDelete(Download $download)
    {
        $download->delete();
        return redirect()->route('admin.downloads')->with('success', 'Đã xóa file!');
    }

    // Auth
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Email hoặc mật khẩu sai!']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // Articles CRUD
    public function articles()
    {
        $articles = Article::latest()->get();
        return view('admin.articles.index', compact('articles'));
    }

    public function articleCreate()
    {
        return view('admin.articles.create');
    }

    public function articleStore(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:articles,slug',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'author' => 'nullable|string|max:255',
            'is_published' => 'nullable|boolean',
        ]);
        $data['is_published'] = $request->boolean('is_published', true);
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }
        Article::create($data);
        return redirect()->route('admin.articles')->with('success', 'Tạo bài viết thành công!');
    }

    public function articleEdit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function articleUpdate(Request $request, Article $article)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:articles,slug,' . $article->id,
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'author' => 'nullable|string|max:255',
            'is_published' => 'nullable|boolean',
        ]);
        $data['is_published'] = $request->boolean('is_published', true);
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('articles', 'public');
        }
        $article->update($data);
        return redirect()->route('admin.articles')->with('success', 'Cập nhật thành công!');
    }

    public function articleDelete(Article $article)
    {
        $article->delete();
        return redirect()->route('admin.articles')->with('success', 'Đã xóa bài viết!');
    }
}
