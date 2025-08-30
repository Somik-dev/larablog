<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use App\Models\Category;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $categories=Category::latest()->take(5)->get();
        $blogs=Post::latest()->take(5)->get();
        $totalblogs = Post::count();
        $totalCategories = Category::count();
        $totalDraftPost = Post::where('status',0)->count();
        $totalPublishedPost = Post::where('status',0)->count();
        return view('admin.home',compact('categories', 'blogs','totalblogs','totalCategories','totalDraftPost','totalPublishedPost'));
    }
}
