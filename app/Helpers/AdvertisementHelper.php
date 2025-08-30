<?php

use App\Models\AdvertisementBanner;

if (!function_exists('getadvertisement_banners')) {
    function getadvertisement_banners($limit = 1)
    {
        return AdvertisementBanner::where('status', 1)
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }
}
