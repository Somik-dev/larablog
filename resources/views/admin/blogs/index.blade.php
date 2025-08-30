@extends('admin.layouts.app')

@push('css')
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Toastify CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
@endpush

@section('title', 'Post List')

@section('content')
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-3 align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0">Post List</h1>
                </div>
                <div class="col-sm-6 text-end">
                    <ol class="breadcrumb float-sm-end mb-0">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Post List</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="container-fluid">

            {{-- Success/Error Messages --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                    <div class="mb-2 mb-md-0">
                        <h3 class="card-title mb-0">Posts</h3>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <select class="form-select form-select-sm" name="status" id="status">
                            <option value="all" {{ request('status') === 'all' || request('status') === null ? 'selected' : '' }}>All Posts</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Draft</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Published</option>
                        </select>
                        <a href="{{ route('admin.blog.create') }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-plus-circle"></i> Add Post
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="myTable" class="table table-bordered table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr class="text-nowrap text-center">
                                    <th>SL</th>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th>Image</th>
                                    <th>Author</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($blogs as $index => $post)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td title="{{ $post->title }}">
                                            {{ \Str::limit($post->title, 15) }}
                                        </td>
                                        <td>{{ $post->category->title ?? 'N/A' }}</td>
                                        <td>{{ Str::limit(strip_tags($post->description), 30) }}</td>
                                        <td>
                                            <img src="{{ asset('assets/images/blog/' . $post->img) }}"
                                                alt="{{ $post->title }}" class="img-thumbnail" style="width: 80px; height: 80px;">
                                        </td>
                                        <td>{{ $post->user->name ?? 'N/A' }}</td>
                                        <td class="text-center">
                                            <span class="badge {{ $post->status ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $post->status ? 'Published' : 'Draft' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <a href="{{ route('admin.blog.show', $post->id) }}"
                                                    class="btn btn-sm btn-outline-primary" title="View">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.blog.edit', $post->id) }}"
                                                    class="btn btn-sm btn-outline-info" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <form action="{{ route('admin.blog.destroy', $post->id) }}" method="POST" class="delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-sm btn-outline-danger delete-btn"
                                                        data-title="{{ $post->title }}" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr class="text-nowrap text-center">
                                    <th>SL</th>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th>Image</th>
                                    <th>Author</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <!-- Toastify JS -->
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize DataTable
            new DataTable('#myTable');

            // Toastify Delete Confirmation
            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const form = this.closest('form');
                    const title = this.getAttribute('data-title');

                    Toastify({
                        text: `Click here to confirm delete: "${title}"`,
                        duration: 5000,
                        close: true,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "#dc3545",
                        stopOnFocus: true,
                        onClick: function () {
                            form.submit();
                        }
                    }).showToast();
                });
            });
        });
    </script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Filter by status -->
    <script>
        $('#status').on('change', function () {
            let selectedStatus = $(this).val();
            let currentUrl = new URL(window.location.href);
            let params = currentUrl.searchParams;

            if (selectedStatus === 'all') {
                params.delete('status');
            } else {
                params.set('status', selectedStatus);
            }

            currentUrl.search = params.toString();
            window.location.href = currentUrl.toString();
        });
    </script>
@endpush
