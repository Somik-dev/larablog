@extends('admin.layouts.app')

@section('content')
<div class="content-header">
    <div class="container-fluid">
       <div class="row mb-2">
          <div class="col-sm-6">
             <h1 class="m-0">Dashboard</h1>
          </div>
          <div class="col-sm-6">
             <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item">Dashboard</li>
             </ol>
          </div>
       </div>
    </div>
 </div>
 <!-- Main content -->
 <div class="content">
    <div class="container-fluid">
       <div class="row">
          <!-- Total Categories -->
          <div class="col-lg-3 col-6">
             <div class="small-box bg-info">
                <div class="inner">
                   <h3>{{ $totalCategories ?? "0" }}</h3>
                   <p>Total Categories</p>
                </div>
                <div class="icon">
                   <i class="ion ion-bag"></i>
                </div>
                <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
             </div>
          </div>
          <!-- Total Posts -->
          <div class="col-lg-3 col-6">
             <div class="small-box bg-success">
                <div class="inner">
                   <h3>{{ $totalblogs ?? "0" }}</h3>
                   <p>Total Posts</p>
                </div>
                <div class="icon">
                   <i class="ion ion-stats-bars"></i>
                </div>
                <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
             </div>
          </div>
          <div class="col-lg-3 col-6">
             <div class="small-box bg-info">
                <div class="inner">
                   <h3>{{ $totalDraftPost ?? '0' }}</h3>
                   <p>Pending Posts</p>
                </div>
                <div class="icon">
                   <i class="ion ion-stats-bars"></i>
                </div>
                <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
             </div>
          </div>
          <div class="col-lg-3 col-6">
             <div class="small-box bg-default">
                <div class="inner">
                   <h3>{{ $totalPublishedPost ?? "0" }} </h3>
                   <p>Published Posts</p>
                </div>
                <div class="icon">
                   <i class="ion ion-stats-bars"></i>
                </div>
                <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
             </div>
          </div>
          <!-- Latest Posts -->
          <div class="col-lg-12 col-12">
             <div class="card">
                <div class="card-header border-transparent">
                   <h3 class="card-title">Latest Posts</h3>
                   <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-card-widget="collapse">
                      <i class="fas fa-minus"></i>
                      </button>
                      <button type="button" class="btn btn-tool" data-card-widget="remove">
                      <i class="fas fa-times"></i>
                      </button>
                   </div>
                </div>
                 <div class="card-body">
                            <table id="postlist" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>SL.</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Desc</th>
                                        <th>Author</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Demo data rows -->
                                    @foreach ($blogs as $sl => $post)
                                        <tr>
                                            <td>{{ $sl + 1 }}</td>
                                            <td>{{ $post->title }}</td>
                                            <td>{{ $post->category->title ?? 'N/A' }}</td>
                                           <td>{!! Str::limit($post->description, 20) !!}</td>
                                            <td>{{ $post->user->name ?? 'N/A' }}</td>
                                            <td>{{ $post->created_at->format('Y-m-d') }}</td>
                                            <td class="d-flex justify-content-between">
                                                <a href="{{ route('admin.blog.show', $post->id) }}"
                                                    class="btn btn-primary btn-sm">View</a>
                                                <a href="{{ route('admin.blog.edit', $post->id) }}"
                                                    class="btn btn-info btn-sm">Edit</a>
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>desc</th>
                                        <th>Author</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                <div class="card-footer clearfix">
                   <a href="{{ route('admin.blogs.index') }}" class="btn btn-sm btn-secondary float-right">View All Post</a>
                </div>
             </div>
          </div>
       </div>
       <div class="row">
          <!-- Latest Categories -->
          <div class="col-lg-12 col-12">
             <div class="card">
                <div class="card-header border-transparent">
                   <h3 class="card-title">Latest Categories</h3>
                   <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-card-widget="collapse">
                      <i class="fas fa-minus"></i>
                      </button>
                      <button type="button" class="btn btn-tool" data-card-widget="remove">
                      <i class="fas fa-times"></i>
                      </button>
                   </div>
                </div>
                <div class="card-body p-0">
                   <div class="table-responsive">
                      <table class="table m-0">
                         <thead>
                            <tr>
                               <th>Category ID</th>
                               <th>Category Name</th>
                               <th>Meta Title</th>
                               <th>Meta Description</th>
                               <th>Date Created</th>
                         </thead>
                         <tbody>
                            @foreach ($categories as $sl => $category)
                            <tr>
                               <td>{{ $sl + 1 }}</td>
                               <td>{{ $category->title }}</td>
                               <td>{{ $category->meta_title }}</td>
                               <td>{{ $category->meta_desc}}</td>
                                <td>{{ $category->created_at->format('Y-m-d') }}</td>
                            </tr>
                            @endforeach
                            <!-- Add more categories as needed -->
                         </tbody>
                      </table>
                   </div>
                </div>
                <div class="card-footer clearfix">
                   <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-secondary float-right">View All Categories</a>
                </div>
             </div>
          </div>
       </div>
    </div>
 </div>
@endsection
