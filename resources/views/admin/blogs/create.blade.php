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
                    <h1 class="m-0">Create Post</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item ">Post List</li>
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
                            <h3 class="card-title">Add New Post</h3>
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
                        <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="card-body">
                                {{-- Basic Info --}}
                                <div class="form-group mb-3">
                                    <label for="postTitle">Post Title</label>
                                    <input type="text" class="form-control" id="postTitle" name="title"
                                        value="{{ old('title') }}">
                                    @error('title')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="postSlug">Slug</label>
                                    <input type="text" class="form-control" id="postSlug" name="slug"
                                        value="{{ old('slug') }}" placeholder="Enter slug (optional)">
                                    @error('slug')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Category & Author --}}
                                <div class="form-group mb-3">
                                    <label for="postCategory">Category</label>
                                    <select class="form-control" id="postCategory" name="category_id">
                                        <option value="">Select Category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="postAuthor">Author</label>
                                    <select class="form-control" id="postAuthor" name="user_id">
                                        <option value="">Select Author</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}"
                                                {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Description --}}
                                <div class="form-group mb-3">
                                    <label for="desc">Description</label>
                                    <textarea class="form-control" id="desc" name="description" rows="4" placeholder="Enter post description">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Image --}}
                                <div class="form-group mb-3">
                                    <label for="postImage">Post Image</label>
                                    <div class="input-group">
                                        <input type="file" class="form-control" id="postImage" name="img">
                                    </div>
                                    @error('img')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- SEO Section --}}
                                <div class="form-group mb-3">
                                    <label for="metaTitle">Meta Title</label>
                                    <input type="text" class="form-control" id="metaTitle" name="meta_title"
                                        value="{{ old('meta_title') }}">
                                    @error('meta_title')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="metaDescription">Meta Description</label>
                                    <textarea class="form-control" id="metaDescription" name="meta_desc" rows="3"
                                        placeholder="Enter meta description">{{ old('meta_desc') }}</textarea>
                                    @error('meta_desc')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="postTags">Meta Keywords</label>
                                    @php
                                        $keywords = old('meta_keywords');
                                        if (is_string($keywords)) {
                                            $keywords = explode(',', $keywords);
                                        }
                                    @endphp
                                    <select class="form-control" id="postTags" name="meta_keywords[]" multiple>
                                        @if ($keywords)
                                            @foreach ($keywords as $keyword)
                                                <option value="{{ trim($keyword) }}" selected>{{ trim($keyword) }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('meta_keywords')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Status & Banner --}}
                                <div class="form-group mb-3">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Draft</option>
                                        <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Published
                                        </option>
                                    </select>
                                </div>

                                <div class="form-check mb-3">
                                    <input type="checkbox" class="form-check-input" id="isBanner" name="is_banner"
                                        value="1" {{ old('is_banner') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isBanner">Display this post as a banner</label>
                                    @error('is_banner')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Submit Buttons --}}
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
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
