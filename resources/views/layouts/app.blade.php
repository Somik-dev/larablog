@php
    $settings = getSiteSettings();
    $favicon = $settings?->fav_icon ?? 'default-favicon.png';
    $logo = $settings?->logo ?? 'default-logo.png';
    $metaTitle = $settings?->meta_title ?? 'Blog';
    $site_name = $settings?->site_name ?? 'Blog';
    $metaDesc = $settings?->meta_desc ?? 'Top business and tech news blog.';
    $metaKeywords = $settings?->meta_keywords ?? 'blog, news, tech, business';
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Page Title --}}
    <title>@yield('title', $metaTitle)</title>

    {{-- Meta Tags --}}
    <meta name="robots" content="index,follow">
    <meta name="googlebot" content="index,follow">
    <meta name="author" content="rony">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="keywords" content="{{ $metaKeywords }}">

    {{-- Open Graph Tags --}}
    <meta property="og:site_name" content="{{  $site_name }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:type" content="article">
    <meta property="og:image" content="{{ asset('uploads/settings/' . $favicon) }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('uploads/settings/' . $favicon) }}">

    {{-- Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
     @stack('css')
    {{-- CSS Libraries --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/lightgallery.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/intlTelInput.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/select2-bootstrap-5-theme.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">

    {{-- Custom Head CSS from Settings --}}
    <style>
        {!! $settings?->headcss !!}
    </style>

    {{-- Extra Head Scripts --}}
    @stack('head')
</head>

<body>
    {{-- Header --}}
    @include('layouts.partials.header')

    {{-- Main Content --}}
    @yield('content')

    {{-- Footer --}}
    @include('layouts.partials.footer')

    {{-- Scroll to Top --}}
    <div class="scrollToTop">
        <i class="fa fa-angle-up"></i>
    </div>

    {{-- JS Libraries --}}
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets/js/lightgallery.min.js') }}"></script>
    <script src="{{ asset('assets/js/owlcarousel.min.js') }}"></script>
    <script src="{{ asset('assets/js/select2.min.js') }}"></script>
    <script src="{{ asset('assets/js/intlTelInput.js') }}"></script>
    <script src="{{ asset('assets/js/intlTelInput-jquery.js') }}"></script>
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

    {{-- Extra Scripts --}}
    @stack('scripts')

    {{-- Custom Footer Script from Settings --}}
    <script>
        {!! $settings?->footscript !!}
    </script>
</body>
</html>
