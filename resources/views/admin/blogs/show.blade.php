@extends('admin.layouts.app')
@section('title','View Post')
@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Post List</h1>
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
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Posts</h3>
                        <a class="float-right" href="{{ route('admin.blog.create') }}">Add Post +</a>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                     <table id="postlist" class="table table-bordered table-hover table-striped align-middle">
       <thead class="table-dark">
        <tr>
            <th colspan="2">Blog Post Details</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th scope="row">Title</th>
            <td>{{ $post->title }}</td>
        </tr>
        <tr>
            <th scope="row">Category</th>
            <td>{{ $post->category->title }}</td>
        </tr>
        <tr>
            <th scope="row">Description</th>
            <td>{!! $post->description !!}</td> {{-- Safe if already sanitized --}}
        </tr>
        <tr>
            <th scope="row">Image</th>
            <td>
                <img src="{{ asset('assets/images/blog/' . $post->img) }}"
                     alt="{{ $post->title }}"
                     class="img-thumbnail"
                     style="max-width: 200px;">
            </td>
        </tr>
        <tr>
            <th scope="row">Published At</th>
            <td>{{ $post->created_at->format('d M, Y') }}</td>
        </tr>
    </tbody>
</table>

                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>
    </div>
</div>
<!-- /.content -->
@endsection
