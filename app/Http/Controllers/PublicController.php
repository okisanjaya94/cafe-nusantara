<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\CafeProfile;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function landing()
    {
        $profile = CafeProfile::first();
        $featuredMenus = Menu::with('category')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->take(6)
            ->get();
        $latestBlogs = Blog::with('author')
            ->where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        return inertia('Public/Landing', [
            'profile' => $profile,
            'featuredMenus' => $featuredMenus,
            'latestBlogs' => $latestBlogs,
            'googleMapsApiKey' => env('GOOGLE_MAPS_API_KEY', ''),
        ]);
    }

    public function menu(Request $request)
    {
        $categories = Category::where('is_active', true)->get();

        $query = Menu::with('category')->where('is_active', true);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $menus = $query->latest()->paginate(12);

        return inertia('Public/Menu', [
            'categories' => $categories,
            'menus' => $menus,
            'filters' => $request->only(['category', 'search']),
        ]);
    }

    public function blog()
    {
        $blogs = Blog::with('author')
            ->where('is_published', true)
            ->latest('published_at')
            ->paginate(9);

        return inertia('Public/Blog', [
            'blogs' => $blogs,
        ]);
    }

    public function blogDetail($slug)
    {
        $blog = Blog::with('author')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $recentBlogs = Blog::with('author')
            ->where('is_published', true)
            ->where('id', '!=', $blog->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return inertia('Public/BlogDetail', [
            'blog' => $blog,
            'recentBlogs' => $recentBlogs,
        ]);
    }
}
