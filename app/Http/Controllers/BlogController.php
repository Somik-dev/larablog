<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    // Show all blog posts
    public function index()
    {
        $posts = Post::where('status',1)->paginate(4);
        return view('blogs.index',compact('posts'));
    }

// Show a single blog post
public function show($slug)
{
    $post = Post::where('status',1)->where('slug', $slug)->firstOrFail();
    $post->increment('views');
    $categories = Category::all();
    $latestPost = Post::where('status',1)->latest()->limit(4)->get();
    $reletedPost =Post::where('status',1)->where('category_id',$post->category_id)->where('id','!=', $post->id)->latest()->limit(3)->get();
    return view('blogs.show', compact('post','categories','latestPost','reletedPost'));
}

//Search a page
public function search(Request $request)
    {
        // Validate the search query
        $request->validate([
            'query' => 'required|string|min:3', // Adjust validation rules as necessary
        ]);
        // Get the search query from the request
        $query = $request->input('query');
        // Search for posts that match the query
        $posts = Post::where('status',1)->where('title', 'like', "%{$query}%")
        ->orWhere('description', 'like', "%{$query}%")
        ->paginate(4);
        // Return a view with the search results
        return view('blogs.search', compact('posts', 'query'));
    }

}
