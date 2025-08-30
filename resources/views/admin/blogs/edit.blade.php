@extends('admin.layouts.app')
@push('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
@endpush
@section('title', 'Post Create')
@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Update Post</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item ">Update Post</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Update Post</h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        <form action="{{ route('admin.blog.update', $post->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="card-body">

                                {{-- Post Title --}}
                                <div class="form-group">
                                    <label for="postTitle">Post Title</label>
                                    <input type="text" class="form-control" id="postTitle" name="title"
                                        value="{{ old('title', $post->title) }}">
                                    @error('title')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Slug (readonly) --}}
                                <div class="form-group">
                                    <label for="postSlug">Slug</label>
                                    <input type="text" class="form-control" id="postSlug" name="slug"
                                        value="{{ old('slug', $post->slug) }}" readonly>
                                    @error('slug')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Category --}}
                                <div class="form-group">
                                    <label for="postCategory">Category</label>
                                    <select class="form-control" id="postCategory" name="category_id">
                                        <option value="">Select Category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Author --}}
                                <div class="form-group">
                                    <label for="postAuthor">Author</label>
                                    <select class="form-control" id="postAuthor" name="user_id">
                                        <option value="">Select Author</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}"
                                                {{ old('user_id', $post->user_id) == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Description (CKEditor) --}}
                                <div class="form-group">
                                    <label for="desc">Description</label>
                                    <textarea class="form-control" id="desc" name="description" rows="4">{{ old('description', $post->description) }}</textarea>
                                    @error('description')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Post Image --}}
                                <div class="form-group">
                                    <label for="postImage">Post Image</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="postImage" name="img">
                                        <label class="custom-file-label" for="postImage">Choose file</label>
                                    </div>
                                    @if ($post->img)
                                        <img src="{{ asset('assets/images/blog/' . $post->img) }}" class="mt-2"
                                            width="120" alt="Post Image">
                                    @endif
                                    @error('img')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Meta Title --}}
                                <div class="form-group">
                                    <label for="metaTitle">Meta Title</label>
                                    <input type="text" class="form-control" id="metaTitle" name="meta_title"
                                        value="{{ old('meta_title', $post->meta_title) }}">
                                    @error('meta_title')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Meta Description --}}
                                <div class="form-group">
                                    <label for="metaDescription">Meta Description</label>
                                    <textarea class="form-control" id="metaDescription" name="meta_desc" rows="3">{{ old('meta_desc', $post->meta_desc) }}</textarea>
                                    @error('meta_desc')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Meta Keywords (Select2) --}}
                                <div class="form-group">
                                    <label for="postTags">Meta Keywords</label>
                                    <select class="form-control" id="postTags" name="meta_keywords[]" multiple="multiple">
                                        @php
                                            $keywords = old(
                                                'meta_keywords',
                                                $post->meta_keywords ? explode(',', $post->meta_keywords) : [],
                                            );
                                        @endphp
                                        @foreach ($keywords as $keyword)
                                            <option value="{{ trim($keyword) }}" selected>{{ trim($keyword) }}</option>
                                        @endforeach
                                    </select>
                                    @error('meta_keywords')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="0" {{ $post->status == 0 ? 'selected' : '' }}>Draft</option>
                                    <option value="1" {{ $post->status == 1 ? 'selected' : '' }}>Published</option>
                                </select>
                            </div>
                            <div class="form-check mb-3">
                                <input type="checkbox" class="form-check-input" id="isBanner" name="is_banner"
                                    value="1" {{ old('is_banner',$post->is_banner) == 1 ? 'checked' : '' }}>
                                <label class="form-check-label" for="isBanner">Display this post as a banner</label>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Update Post</button>
                                <button type="reset" class="btn btn-secondary">Reset</button>
                            </div>
                        </form>

                    </div>
                    <!-- /.card -->
                </div>
            </div>
        </div>
    </div>
    <!-- /.content -->
@endsection

{{-- Script Section --}}
@push('scripts')
    <!-- jQuery (Must be before Select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- CKEditor 5 -->
    <script src="https://cdn.ckeditor.com/ckeditor5/37.1.0/classic/ckeditor.js"></script>
    <script src="https://unpkg.com/@ckeditor/ckeditor5-inspector@4.1.0/build/inspector.js"></script>

    <script>
        // Slug generator function
        const generateSlug = (text) => {
            return text
                .toString()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '')
                .replace(/-{2,}/g, '-');
        };

        // Initialize when DOM is ready
        document.addEventListener('DOMContentLoaded', () => {
            // Auto slug from title
            const titleInput = document.querySelector('#postTitle');
            const slugInput = document.querySelector('#postSlug');
            let slugEdited = false;

            if (slugInput && titleInput) {
                slugInput.addEventListener('input', () => slugEdited = true);
                titleInput.addEventListener('input', () => {
                    if (!slugEdited) {
                        slugInput.value = generateSlug(titleInput.value);
                    }
                });
            }

            // CKEditor Init
            ClassicEditor
                .create(document.querySelector('#desc'), {
                    toolbar: {
                        items: [
                            'heading', '|', 'bold', 'italic', 'link',
                            'bulletedList', 'numberedList', '|',
                            'indent', 'outdent', '|',
                            'imageUpload', 'blockQuote', 'insertTable',
                            'mediaEmbed', '|', 'undo', 'redo',
                            'alignment', 'fontSize', 'fontColor',
                            'highlight', 'codeBlock'
                        ]
                    },
                    image: {
                        toolbar: ['imageTextAlternative', 'imageStyle:full', 'imageStyle:side']
                    },
                    table: {
                        contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells']
                    },
                    language: 'en'
                })
                .then(editor => {
                    window.editor = editor;
                    CKEditorInspector.attach(editor, {
                        isCollapsed: true
                    });
                })
                .catch(error => console.error(error));

            // Select2 Init
            $('#postTags').select2({
                tags: true,
                tokenSeparators: [',']
            });

            // File name label update
            const postImageInput = document.querySelector('#postImage');
            if (postImageInput) {
                postImageInput.addEventListener('change', function(e) {
                    const fileName = e.target.files[0]?.name;
                    if (fileName) {
                        e.target.nextElementSibling.innerText = fileName;
                    }
                });
            }
        });
    </script>
@endpush
