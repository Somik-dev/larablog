@extends('admin.layouts.app')

@push('css')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Toastr CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />

    <style>
        .form-group img {
            border: 1px solid #ddd;
            padding: 4px;
            background: #f8f8f8;
        }
        .card-body .form-group {
            margin-bottom: 20px;
        }
        .select2-container .select2-selection--multiple {
            min-height: 38px;
        }
    </style>
@endpush

@section('title', 'Web Settings')

@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">

                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">General Settings</h3>
                    </div>

                    <form id="webSettingsForm" method="POST" action="{{ route('admin.settings.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">

                            {{-- Upload Logo & Favicon --}}
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="logo">Upload Logo</label>
                                    <input type="file" id="logo" name="logo" class="form-control-file" accept="image/*">
                                    <img id="logo_preview" src="{{ asset('uploads/settings/' . ($settings->logo ?? '')) }}" alt="Current Logo" style="max-height:60px; margin-top:10px; {{ empty($settings->logo) ? 'display:none;' : '' }}">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="fav_icon">Upload Favicon</label>
                                    <input type="file" id="fav_icon" name="fav_icon" class="form-control-file" accept="image/*">
                                    <img id="favicon_preview" src="{{ asset('uploads/settings/' . ($settings->fav_icon ?? '')) }}" alt="Current Favicon" style="max-height:40px; margin-top:10px; {{ empty($settings->fav_icon) ? 'display:none;' : '' }}">
                                </div>
                            </div>

                            {{-- Dynamic Fields --}}
                            @php
                                $fields = [
                                    ['name' => 'site_name', 'label' => 'Site Name', 'type' => 'text', 'required' => true],
                                    ['name' => 'phone', 'label' => 'Phone Number', 'type' => 'text'],
                                    ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
                                    ['name' => 'address', 'label' => 'Address', 'type' => 'text'],
                                    ['name' => 'fb', 'label' => 'Facebook Link', 'type' => 'url'],
                                    ['name' => 'insta', 'label' => 'Instagram Link', 'type' => 'url'],
                                    ['name' => 'twitter', 'label' => 'Twitter', 'type' => 'url'],
                                    ['name' => 'map_url', 'label' => 'Map URL', 'type' => 'url'],
                                    ['name' => 'copyright', 'label' => 'Copyright', 'type' => 'text'],
                                    ['name' => 'meta_title', 'label' => 'Meta Title', 'type' => 'text'],
                                    ['name' => 'meta_desc', 'label' => 'Meta Description', 'type' => 'text'],
                                    ['name' => 'blog_meta_title', 'label' => 'Blog Meta Title', 'type' => 'text'],
                                    ['name' => 'blog_meta_description', 'label' => 'Blog Meta Description', 'type' => 'text'],
                                    ['name' => 'blog_meta_keywords', 'label' => 'Blog Meta Keywords', 'type' => 'select2'],
                                    ['name' => 'contact_meta_title', 'label' => 'Contact Meta Title', 'type' => 'text'],
                                    ['name' => 'contact_meta_description', 'label' => 'Contact Meta Description', 'type' => 'text'],
                                    ['name' => 'headcss', 'label' => 'Header CSS', 'type' => 'textarea'],
                                    ['name' => 'footscript', 'label' => 'Footer Script', 'type' => 'textarea'],
                                    ['name' => 'shareplugin', 'label' => 'Share Plugin Link', 'type' => 'textarea'],
                                    ['name' => 'contact_meta_keywords', 'label' => 'Contact Meta Keywords', 'type' => 'select2'],
                                    ['name' => 'meta_keywords', 'label' => 'Meta Keywords', 'type' => 'select2'],
                                ];
                            @endphp

                            <div class="row">
                                @foreach ($fields as $field)
                                    @php
                                        $value = old($field['name'], $settings->{$field['name']} ?? '');
                                    @endphp

                                    @if ($field['type'] === 'select2')
                                        @php $keywords = is_array($value) ? $value : explode(',', $value); @endphp
                                        <div class="col-md-4 form-group">
                                            <label for="{{ $field['name'] }}">{{ $field['label'] }}</label>
                                            <select name="{{ $field['name'] }}[]" id="{{ $field['name'] }}" class="form-control keyword-select" multiple>
                                                @foreach ($keywords as $keyword)
                                                    @if (trim($keyword) !== '')
                                                        <option value="{{ trim($keyword) }}" selected>{{ trim($keyword) }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                    @elseif($field['type'] === 'textarea')
                                        <div class="col-md-12 form-group">
                                            <label for="{{ $field['name'] }}">{{ $field['label'] }}</label>
                                            <textarea id="{{ $field['name'] }}" name="{{ $field['name'] }}" class="form-control" rows="4">{{ $value }}</textarea>
                                        </div>
                                    @else
                                        <div class="col-md-{{ in_array($field['name'], ['copyright','meta_title','meta_desc','blog_meta_title','blog_meta_description','contact_meta_title','contact_meta_description']) ? '4' : '6' }} form-group">
                                            <label for="{{ $field['name'] }}">{{ $field['label'] }}</label>
                                            <input type="{{ $field['type'] }}" id="{{ $field['name'] }}" name="{{ $field['name'] }}" class="form-control" value="{{ $value }}" {{ !empty($field['required']) ? 'required' : '' }}>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <span id="btnText">Save</span>
                                <span id="btnLoader" class="spinner-border spinner-border-sm text-light d-none"></span>
                            </button>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <!-- JS Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('webSettingsForm');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnLoader = document.getElementById('btnLoader');

            // Initialize Select2
            $('.keyword-select').select2({
                tags: true,
                tokenSeparators: [',']
            });

            // Preview image (logo & favicon)
            ['logo', 'fav_icon'].forEach(id => {
                const input = document.getElementById(id);
                if (input) {
                    input.addEventListener('change', function (e) {
                        if (e.target.files.length) {
                            const reader = new FileReader();
                            reader.onload = e => {
                                const preview = document.getElementById(`${id}_preview`);
                                preview.src = e.target.result;
                                preview.style.display = 'block';
                            };
                            reader.readAsDataURL(e.target.files[0]);
                        }
                    });
                }
            });

            // Submit via Fetch API
            form.addEventListener('submit', async function (e) {
                e.preventDefault();

                btnText.classList.add('d-none');
                btnLoader.classList.remove('d-none');
                submitBtn.disabled = true;

                const formData = new FormData(form);

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: formData
                    });

                    const result = await response.json();

                    if (response.ok) {
                        toastr.success(result.message);
                        form.reset();
                        ['logo_preview', 'favicon_preview'].forEach(id => {
                            const img = document.getElementById(id);
                            if (img) img.style.display = 'none';
                        });
                    } else if (result.errors) {
                        Object.values(result.errors).forEach(error => {
                            toastr.error(error[0]);
                        });
                    } else {
                        toastr.error(result.message || 'Something went wrong.');
                    }
                } catch (error) {
                    toastr.error('Unexpected error occurred.');
                } finally {
                    btnText.classList.remove('d-none');
                    btnLoader.classList.add('d-none');
                    submitBtn.disabled = false;
                }
            });
        });
    </script>
@endpush
