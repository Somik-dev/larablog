@extends('layouts.app')

@section('title', $post->meta_title)
@section('description', $post->meta_desc)
@section('keywords', $post->meta_keywords)

@section('content')

<!-- ======================= Breadcrumb Start ============================ -->
<div class="breadcrumb_sec py-3">
    <div class="container">
        <nav>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item active">{{ $post->category->title }}</li>
            </ol>
        </nav>
    </div>
</div>
<!-- ======================= Breadcrumb End ============================ -->
  {{--  advertisement  --}}
  @include('layouts.partials.banner')
  {{--  end  --}}
<!-- ======================= Blog Details Start ============================ -->
<div class="blog_details_section bg-white overflow-hidden pt-4 pb-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-xl-3 order-xl-2">
                @include('layouts.partials.sidebar')
            </div>
            <div class="col-xl-9 order-xl-1">
                <div class="single_post blog_wrapper border p-3 p-xl-4 rounded">
                    <div class="single_photo mb-3">
                        <img src="{{ asset('assets/images/blog/'.$post->img) }}" class="rounded w-100" alt="{{ $post->title }}">
                    </div>

                    <div class="short_info d-sm-flex align-items-center mb-3">
                        <div class="mb-2 mb-sm-0 me-3 d-flex align-items-center">
                            <div class="icon me-1"><img src="{{ asset('assets/images/tag.svg') }}" alt="Tag"></div>
                            <div class="date"><span>{{ $post->category->title }}</span></div>
                        </div>
                        <div class="mb-2 mb-sm-0 me-3 d-flex align-items-center">
                            <div class="icon me-1"><img src="{{ asset('assets/images/calendar.svg') }}" alt="Date"></div>
                            <div class="date"><span>{{ $post->created_at->format('d M, Y') }}</span></div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="icon me-1"><img src="{{ asset('assets/images/eye.svg') }}" alt="Views"></div>
                            <div class="date"><span>{{ $post->views }}</span></div>
                        </div>
                    </div>

                    <div class="title mb-3">
                        <h1>{{ $post->title }}</h1>
                    </div>

                    <div class="desc">
                        {!! $post->description !!}
                    </div>
                </div>

                <div class="sharethis-sticky-share-buttons"></div>

            </div>
        </div>
    </div>
</div>
<!-- ======================= Blog Details End ============================ -->

<!-- ======================= Related Posts Start ============================ -->
<div class="related_section pt-4 pb-4 border-top">
    <div class="container">
        <div class="section_heading pb-4">
            <h1 class="section_title">You may also like</h1>
        </div>
        <div class="related_posts owl-theme owl-carousel">
            @foreach ($reletedPost as $post)
                <div class="blog_post p-3 p-lg-4 card h-100 bg-transparent shadow-sm border-opacity-10">
                    <div class="blog_img mb-4 position-relative">
                        <a href="{{ route('blog.show', $post->slug) }}">
                            <img class="img-fluid rounded z-3" src="{{ asset('assets/images/blog/'.$post->img) }}" alt="{{ $post->title }}">
                        </a>
                    </div>

                    <div class="short_info d-sm-flex align-items-center mb-3">
                        <div class="mb-2 mb-sm-0 me-3 d-flex align-items-center">
                            <div class="icon me-1"><img src="{{ asset('assets/images/tag.svg') }}" alt="Tag"></div>
                            <div class="date"><span>{{ $post->category->title }}</span></div>
                        </div>
                        <div class="mb-2 mb-sm-0 me-3 d-flex align-items-center">
                            <div class="icon me-1"><img src="{{ asset('assets/images/calendar.svg') }}" alt="Date"></div>
                            <div class="date"><span>{{ $post->created_at->format('d M, Y') }}</span></div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="icon me-1"><img src="{{ asset('assets/images/eye.svg') }}" alt="Views"></div>
                            <div class="date"><span>{{ $post->views }}</span></div>
                        </div>
                    </div>

                    <div class="blog_content card-body p-0">
                        <h3 class="mb-3">
                            <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                        </h3>
                        <div class="blog_desc mb-2">
                          {{ Str::limit(strip_tags($post->description), 100) }}
                        </div>
                    </div>

                    <hr>
                    <div class="card-footer mt-2 bg-transparent border-0 blog_content p-0">
                        <a class="learn_more" href="{{ route('blog.show', $post->slug) }}">Read More</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<!-- ======================= Related Posts End ============================ -->

@endsection

@push('scripts')
<script type="text/javascript" src="https://platform-api.sharethis.com/js/sharethis.js#property={{ getSiteSettings()->shareplugin }}&product=sticky-share-buttons&source=platform" async="async"></script>
@endpush
