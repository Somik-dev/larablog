<!-- banner advertisement start -->
@php
    $banners = getadvertisement_banners();
@endphp

@if ($banners->isNotEmpty())
    @foreach ($banners as $banner)
        <div class="blog_section bg-white overflow-hidden pt-4 pb-4">
            <div class="container">
                <div class="row g-4">
                    <div class="col-12 mt-0">
                        <a href="{{ route('advertisement.clicks',$banner->id )}}" target="_blank" rel="noopener noreferrer">
                            <div class="ad-banner">
                                <img
                                    src="{{ asset('uploads/advertisements/' . $banner->img) }}"
                                    alt="{{ $banner->alt_text ?? 'Advertisement Banner' }}"
                                    class="ad-image img-fluid"
                                >
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endif
<!-- banner advertisement end -->

