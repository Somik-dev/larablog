@extends('layouts.app')

@php
    $settings = getSiteSettings();
@endphp

@section('title', $settings->meta_title ?? 'Blog')
@section('description', $settings->meta_desc ?? '')
@section('keywords', $settings->meta_keywords ?? '')

@section('content')
    <!-- ======================= slider section  ============================ -->
    <div class="slider_section bg-white overflow-hidden pt-4 pb-4">
        <div class="container">

            <div class="row g-4">
                <!-- Left side large banner -->
                @if ($mainBanner)
                    <div class="col-lg-8">
                        <a href="{{ route('blog.show', $mainBanner->slug) }}" class="banner">
                            <div class="banner-left">
                                <img src="{{ asset('assets/images/blog/' . $mainBanner->img) }}" class="img-fluid w-100"
                                    alt="{{ $mainBanner->title }}">
                                <div class="banner-content">
                                    <h2>{{ $mainBanner->title }}</h2>
                                    <p>{{ Str::limit(strip_tags($mainBanner->description), 120) }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endif

                <!-- Right side small banners -->
                <div class="col-lg-4">
                    <div class="row">
                        @foreach ($otherBanners as $banner)
                            <div class="col-12 mb-3">
                                <a href="{{ route('blog.show', $banner->slug) }}" class="banner">
                                    <div class="banner-small">
                                        <img src="{{ asset('assets/images/blog/' . $banner->img) }}" class="img-fluid w-100"
                                            alt="{{ $banner->title }}">
                                        <div class="banner-content">
                                            <h3>{{ $banner->title }}</h3>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>


        </div>
    </div>
    <!-- ======================= slider End  ============================ -->

    @include('layouts.partials.banner')

    <div class="blog_section bg-white overflow-hidden pt-4 pb-4">
     <div class="container">
    <div class="row g-4">
        <!-- Sidebar -->
        <div class="col-xl-3 order-xl-2">
            @include('layouts.partials.sidebar')
        </div>

        <!-- Blog Posts -->
        <div class="col-xl-9 order-xl-1">
            <div class="blog_wrapper">
                <div class="row gy-4">
                    @forelse ($posts as $post)
                        <div class="col-md-6">
                            <div class="card h-100 border-0 shadow-sm hover-shadow rounded-4">
                                <div class="position-relative overflow-hidden rounded-top-4">
                                    <a href="{{ route('blog.show', $post->slug) }}">
                                        <img class="img-fluid w-100 hover-zoom transition"
                                             src="{{ asset('assets/images/blog/' . $post->img) }}"
                                             alt="{{ $post->title }}">
                                    </a>
                                </div>

                                <div class="card-body">
                                    <div class="d-flex flex-wrap gap-3 small text-muted mb-3">
                                        <div class="d-flex align-items-center gap-1">
                                            <img src="{{ asset('assets/images/tag.svg') }}" width="16" alt="Tag">
                                            <span>{{ $post->category->title ?? 'Uncategorized' }}</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <img src="{{ asset('assets/images/calendar.svg') }}" width="16" alt="Date">
                                            <span>{{ $post->created_at->format('d M, Y') }}</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <img src="{{ asset('assets/images/eye.svg') }}" width="16" alt="Views">
                                            <span>{{ $post->views ?? 0 }}</span>
                                        </div>
                                    </div>

                                    <h5 class="card-title mb-2">
                                        <a href="{{ route('blog.show', $post->slug) }}" class="text-decoration-none text-dark fw-semibold">
                                            {{ Str::limit($post->title, 80) }}
                                        </a>
                                    </h5>

                                    <p class="card-text text-muted small">
                                        {!! Str::limit(strip_tags($post->description), 100) !!}
                                    </p>
                                </div>

                                <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-4">
                                    <a class="btn btn-outline-primary btn-sm" href="{{ route('blog.show', $post->slug) }}">
                                        Read More
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info">No blog posts available at the moment.</div>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="pagination mt-5 mb-2 d-flex justify-content-center">
                    {{ $posts->links('pagination::bootstrap-5') }}
                </div>

                <!-- See More -->
                @if ($posts->count())
                    <div class="text-center mt-4">
                        <a class="btn btn-primary px-4 py-2" href="{{ route('blog.index') }}">
                            See More Posts
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

    </div>
@endsection
