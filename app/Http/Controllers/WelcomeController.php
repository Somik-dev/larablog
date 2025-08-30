<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Post;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{

 public function index()
{

    $posts = Post::where('status', 1)
                 ->latest()
                 ->paginate(4);


    $mainBanner = Post::where('status', 1)
                      ->where('is_banner', 1)
                      ->first();


    $otherBanners = Post::where('status', 1)
                        ->inRandomOrder()
                        ->limit(2)
                        ->get();


    $latestPosts = getLatestPosts();

    return view('welcome', compact('posts', 'mainBanner', 'otherBanners', 'latestPosts'));
}



}
