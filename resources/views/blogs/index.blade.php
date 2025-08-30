@extends('layouts.app')

@section('title', getSiteSettings()->blog_meta_title)
@section('description', getSiteSettings()->blog_meta_description)
@section('keywords', getSiteSettings()->blog_meta_keywords)

@section('content')
    <!-- ======================= Breadcrumb Start ============================ -->
    <div class="breadcrumb_sec py-3">
        <div class="container">
            <nav>
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active">Blog</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- ======================= Breadcrumb End ============================ -->

    {{--  advertisement  --}}
    @include('layouts.partials.banner')
    {{--  end  --}}

    <div class="blog_section bg-white overflow-hidden pt-4 pb-4">
        <div class="container">
            <div class="row g-4">
                <!-- Sidebar -->
                <div class="col-xl-3 order-xl-2">
                    @include('layouts.partials.sidebar')
                </div>

                <!-- Main Blog Content -->
                <div class="col-xl-9 order-xl-1">
                    <div class="blog_wrapper">
                        <div class="row gy-4">
                            @foreach ($posts as $post)
                                <div class="col-md-6">
                                    <div class="blog_post p-3 p-lg-4 card h-100 bg-transparent shadow-sm border-opacity-10">

                                        <!-- Blog Image -->
                                        <div class="blog_img mb-4 position-relative">
                                            <a href="{{ route('blog.show', $post->slug) }}">
                                                <img class="img-fluid rounded z-3"
                                                    src="{{ asset('assets/images/blog/' . $post->img) }}"
                                                    alt="{{ $post->title }}">
                                            </a>
                                        </div>

                                        <!-- Blog Content -->
                                        <div class="blog_content card-body p-0">
                                            <div class="short_info d-sm-flex align-items-center mb-3">

                                                <!-- Category -->
                                                <div class="mb-2 mb-sm-0 me-3">
                                                    <div class="d-flex align-items-center">
                                                        <div class="icon me-1">
                                                            <img src="{{ asset('assets/images/tag.svg') }}" alt="Tag">
                                                        </div>
                                                        <div class="date">
                                                           {{ $post->category->title ?? 'Uncategorized' }}
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Date -->
                                                <div class="mb-2 mb-sm-0 me-3">
                                                    <div class="d-flex align-items-center">
                                                        <div class="icon me-1">
                                                            <img src="{{ asset('assets/images/calendar.svg') }}"
                                                                alt="Date">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Views -->
                                                <div>
                                                    <div class="d-flex align-items-center">
                                                        <div class="icon me-1">
                                                            <img src="{{ asset('assets/images/eye.svg') }}" alt="View">
                                                        </div>
                                                        <div class="date">
                                                            {{ $post->views }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Title -->
                                            <h3 class="mb-3">
                                                <a href="{{ route('blog.show', $post->slug) }}">
                                                    {{ $post->title }}
                                                </a>
                                            </h3>

                                            <!-- Description -->
                                            <div class="blog_desc mb-2">
                                                {!! \Illuminate\Support\Str::limit(strip_tags($post->description), 100) !!}
                                            </div>
                                        </div>

                                        <hr>

                                        <!-- Read More -->
                                        <div class="card-footer mt-2 bg-transparent border-0 blog_content p-0">
                                            <a class="learn_more" href="{{ route('blog.show', $post->slug) }}">
                                                Read More
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="pagination mt-5 mb-2 d-flex justify-content-center">
                        {{ $posts->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
