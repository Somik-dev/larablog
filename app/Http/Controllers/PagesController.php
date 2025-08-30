<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\About;
use App\Models\Category;
use App\Models\Disclaimer;
use Illuminate\Http\Request;
use App\Models\AdvertisementBanner;

class PagesController extends Controller
{
 public function about()
    {
        $content = About::first();
        return view('pages.about', compact('content'));
    }
public function disclaimer()
    {
        $content = Disclaimer::first();
        return view('pages.disclaimer', compact('content'));
    }

  //advertiseMent Banner Click Count

public function clicks($id)
{
    $banner = AdvertisementBanner::find($id);

    if (!$banner || !$banner->link) {
        abort(404, 'Advertisement not found or invalid link.');
    }

    $banner->increment('clicks');

    return redirect()->away($banner->link);
}

//sitemap

  public function sitemap()
{
    return view('pages.sitemap');
}

 public function xml()
    {
        $categories = getCategories(); // or Category::all()
        $posts = Post::where('status', 1)->get();

        $staticUrls = [
            route('blog.home'),
            route('about.index'),
            route('disclaimer.index'),
            route('privacy.index'),
            route('terms.index'),
            route('sitemap.index'),
        ];

        return response()
            ->view('pages.xmlsitemap', compact('categories', 'posts', 'staticUrls'))
            ->header('Content-Type', 'application/xml');
    }

}
