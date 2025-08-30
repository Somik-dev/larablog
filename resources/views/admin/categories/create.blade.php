@extends('admin.layouts.app')
<style>
    .select2-selection__rendered:empty {
        display: none !important;
    }

    .ck-inspector-wrapper {
        display: none !important;
    }

    li.select2-selection__choice {
        padding: 3px 11px !important;
    }

    button.select2-selection__choice__remove {
        padding: 3px 2px !important;
        margin: 0px 0px !important;
    }
</style>
@push('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush
@section('title', 'Create Category')

@section('content')
    <!-- Page Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Create Category</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Create Category</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Form Column -->
                <div class="col-md-8 col-lg-6">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Add New Category</h3>
                        </div>

                        <form action="{{ route('admin.categories.store') }}" method="POST">
                            @csrf
                            <div class="card-body">

                                {{-- Title --}}
                                <div class="form-group">
                                    <label for="title">Category Title <span class="text-danger">*</span></label>
                                    <input type="text" id="title" name="title"
                                        class="form-control @error('title') is-invalid @enderror"
                                        placeholder="Enter category title" value="{{ old('title') }}" required>
                                    @error('title')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Slug --}}
                                <div class="form-group">
                                    <label for="slug">Slug <small>(auto-generated)</small> <span
                                            class="text-danger">*</span></label>
                                    <input type="text" id="slug" name="slug"
                                        class="form-control @error('slug') is-invalid @enderror" placeholder="Enter slug"
                                        value="{{ old('slug') }}" required>
                                    @error('slug')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Meta Title --}}
                                <div class="form-group">
                                    <label for="meta_title">Meta Title</label>
                                    <input type="text" id="meta_title" name="meta_title"
                                        class="form-control @error('meta_title') is-invalid @enderror"
                                        placeholder="Enter meta title" value="{{ old('meta_title') }}">
                                    @error('meta_title')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>


                                {{--  Meta description   --}}
                                <div class="form-group">
                                    <label for="meta_desc">Meta Description</label>
                                    <input type="text" id="meta_desc" name="meta_desc"
                                        class="form-control @error('meta_desc') is-invalid @enderror"
                                        placeholder="Enter meta title" value="{{ old('meta_desc') }}">
                                    @error('meta_desc')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                {{-- Meta Keywords (Select2 Tags) --}}
                                <div class="form-group">
                                    <label for="postTags">Meta Keywords</label>
                                    @php
                                        $keywords = old('meta_keywords');
                                        if (is_string($keywords)) {
                                            $keywords = explode(',', $keywords);
                                        }
                                    @endphp

                                    <select name="meta_keywords[]" id="postTags"
                                        class="form-control @error('meta_keywords') is-invalid @enderror" multiple>
                                        @if ($keywords)
                                            @foreach ($keywords as $keyword)
                                                <option value="{{ trim($keyword) }}" selected>{{ trim($keyword) }}</option>
                                            @endforeach
                                        @endif
                                    </select>

                                    @error('meta_keywords')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="card-footer text-right">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <button type="reset" class="btn btn-secondary">Reset</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /.col -->
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const titleInput = document.querySelector('#title');
            const slugInput = document.querySelector('#slug');
            let slugEdited = false;

            // Auto-generate slug
            if (titleInput && slugInput) {
                slugInput.addEventListener('input', () => slugEdited = true);
                titleInput.addEventListener('input', () => {
                    if (!slugEdited) {
                        slugInput.value = generateSlug(titleInput.value);
                    }
                });
            }

            // Slug generator
            function generateSlug(text) {
                return text.toString()
                    .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '')
                    .replace(/-{2,}/g, '-');
            }

            // Select2 tag init
            $('#postTags').select2({
                tags: true,
                tokenSeparators: [','],
                placeholder: 'Enter or select keywords',
                width: '100%'
            });
        });
    </script>
@endpush
