<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

// Show a single blog post
public function show($slug)
{
    $categoryId = Category::where('slug',$slug)->firstOrFail();
    $posts = Post::where('status',1)->where('category_id', $categoryId->id)->get();
    $categories = Category::all();
    $latestPost =Post::where('status',1)->latest()->limit(4)->get();
    return view('blogs.category', compact('posts'));
}

}
