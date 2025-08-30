<?php

use App\Models\Post;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use App\Models\AdvertisementBanner;
use Illuminate\Support\Facades\Cache;

if (!function_exists('getSiteSettings')) {
    function getSiteSettings() {
        return Cache::remember('site_settings', 3600, function () {
            $settings = DB::table('settings')->first();

            return $settings ?: (object)[
                'site_name'            => 'Default Site Name',
                'logo'                 => 'default-logo.png',
                'fav_icon'             => 'default-favicon.png',
                'phone'                => '',
                'email'                => '',
                'address'              => '',
                'fb'                   => '',
                'insta'                => '',
                'twitter'              => '',
                'map_url'              => '',
                'copyright'            => '',
                'meta_title'           => '',
                'meta_desc'            => '',
                'meta_keywords'        => '',
                'blog_meta_title'      => '',
                'blog_meta_description'=> '',
                'blog_meta_keywords'   => '',
                'contact_meta_title'   => '',
                'contact_meta_description'=> '',
                'contact_meta_keywords'=> '',
            ];
        });
    }
}



if (!function_exists('getCategories')) {
    function getCategories() {
        return Cache::remember('categories', 3600, function () {
            return Category::withCount([
                'posts' => function ($query) {
                    $query->where('status', 1);
                }
            ])->get();
        });
    }
}


if (!function_exists('getLatestPosts')) {
    function getLatestPosts($limit = 4) {
        return Cache::remember("latest_posts_{$limit}", 600, function () use ($limit) {
            return Post::where('status',1)->latest()->limit($limit)->get();
        });
    }
}










