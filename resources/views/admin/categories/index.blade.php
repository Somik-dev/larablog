@extends('admin.layouts.app')
<style>
    .select2-container {
        width: 100% !important;
    }
</style>
@push('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
@endpush
@section('title', 'Category List')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Category List</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Category List</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content" x-data="categoryModalHandler()" x-init="initModals()" x-ref="modalComponent">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">

                    <!-- Category Card -->
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title">Categories</h3>
                            <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-success">Create New</a>
                        </div>

                        <div class="card-body">
                            <table id="myTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>SL.</th>
                                        <th>Category Name</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($categories as $sl => $category)
                                        <tr>
                                            <td>{{ $sl + 1 }}</td>
                                            <td>{{ $category->title }}</td>
                                            <td>{{ $category->created_at ? $category->created_at->format('Y-m-d') : 'N/A' }}
                                            </td>
                                            <td>
                                                <!-- View button triggers modal and fetches data -->
                                                <button class="btn btn-sm btn-primary"
                                                    @click.prevent="openViewModal({{ $category->id }})">View</button>

                                                <button class="btn btn-sm btn-info"
                                                    @click.prevent="openEditModal('{{ route('admin.categories.update', $category->id) }}', '{{ $category->title }}')">
                                                    Edit
                                                </button>

                                                <button class="btn btn-sm btn-danger"
                                                    @click.prevent="openDeleteModal('{{ route('admin.categories.destroy', $category->id) }}', '{{ $category->title }}')">
                                                    Delete
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- View Modal -->
                    <div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true" x-ref="viewModal">
                        <div class="modal-dialog">
                            <div class="modal-content" x-data="{ loading: false }" x-on:modal-show.window="loading = false">
                                <div class="modal-header">
                                    <h5 class="modal-title">Category Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body" x-show="!loading" style="min-height: 100px;">
                                    <p><strong>Title:</strong> <span x-text="viewTitle"></span></p>
                                    <p><strong>Meta Title:</strong> <span x-text="metaTitle"></span></p>
                                    <p><strong>Meta Keywords:</strong> <span x-text="metaKeywords"></span></p>
                                    <p><strong>Created At:</strong> <span x-text="viewCreatedAt"></span></p>
                                </div>
                                <div class="modal-body text-center" x-show="loading" style="min-height: 100px;">
                                    Loading...
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true" x-ref="editModal">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <form @submit.prevent="submitEditForm">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Category</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Category Title</label>
                                            <input type="text" name="title" class="form-control" x-model="editTitle">
                                            <p class="text-danger small mt-1" x-show="editErrors.title"
                                                x-text="editErrors.title"></p>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Meta Title</label>
                                            <input type="text" name="meta_title" class="form-control"
                                                x-model="editMetaTitle">
                                            <p class="text-danger small mt-1" x-show="editErrors.meta_title"
                                                x-text="editErrors.meta_title"></p>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Meta Description</label>
                                            <textarea name="meta_desc" class="form-control" rows="3" x-model="editMetaDesc"></textarea>
                                            <p class="text-danger small mt-1" x-show="editErrors.meta_desc"
                                                x-text="editErrors.meta_desc"></p>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Meta Keywords (comma separated)</label>
                                            <input type="text" name="meta_keywords" class="form-control"
                                                x-model="editMetaKeywords">
                                            <p class="text-danger small mt-1" x-show="editErrors.meta_keywords"
                                                x-text="editErrors.meta_keywords"></p>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>



                    <!-- Delete Modal -->
                    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true" x-ref="deleteModal">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST" :action="deleteAction">
                                    @csrf
                                    @method('DELETE')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Confirm Delete</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to delete <strong x-text="deleteTitle"></strong>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- Make sure Axios is loaded for AJAX -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <!-- Make sure Bootstrap JS bundle is loaded for modal functionality -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>

<script>
let table = new DataTable('#myTable');
</script>
    <script>
        function categoryModalHandler() {
            return {
                editModal: null,
                deleteModal: null,
                viewModal: null,

                editAction: '',
                deleteAction: '',

                editTitle: '',
                editMetaTitle: '',
                editMetaDesc: '',
                editMetaKeywords: '',

                deleteTitle: '',

                viewTitle: '',
                metaTitle: '',
                metaKeywords: '',
                viewCreatedAt: '',
                loading: false,

                editErrors: {},

                initModals() {
                    this.editModal = new bootstrap.Modal(this.$refs.editModal);
                    this.deleteModal = new bootstrap.Modal(this.$refs.deleteModal);
                    this.viewModal = new bootstrap.Modal(this.$refs.viewModal);
                },

                openEditModal(action, category) {
                    this.editErrors = {};
                    this.editAction = action;
                    this.editTitle = category.title || '';
                    this.editMetaTitle = category.meta_title || '';
                    this.editMetaDesc = category.meta_desc || '';
                    this.editMetaKeywords = category.meta_keywords || '';
                    this.editModal.show();
                },

                validateEditForm() {
                    this.editErrors = {};

                    if (!this.editTitle.trim()) {
                        this.editErrors.title = "Title is required.";
                    }

                    if (this.editMetaTitle.length > 255) {
                        this.editErrors.meta_title = "Meta title should not exceed 255 characters.";
                    }

                    if (this.editMetaDesc.length > 500) {
                        this.editErrors.meta_desc = "Meta description should not exceed 500 characters.";
                    }

                    if (this.editMetaKeywords.length > 255) {
                        this.editErrors.meta_keywords = "Meta keywords should not exceed 255 characters.";
                    }

                    return Object.keys(this.editErrors).length === 0;
                },

                submitEditForm() {
                    if (!this.validateEditForm()) {
                        return;
                    }

                    // Proceed with form submission
                    axios.post(this.editAction, {
                            title: this.editTitle,
                            meta_title: this.editMetaTitle,
                            meta_desc: this.editMetaDesc,
                            meta_keywords: this.editMetaKeywords
                        })
                        .then(() => {
                            this.editModal.hide();
                            // Optionally trigger reload or update the list
                        })
                        .catch(error => {
                            // Handle server-side validation errors
                            if (error.response && error.response.data.errors) {
                                this.editErrors = error.response.data.errors;
                            }
                        });
                },

                openDeleteModal(action, title) {
                    this.deleteAction = action;
                    this.deleteTitle = title;
                    this.deleteModal.show();
                },

                openViewModal(id) {
                    this.viewTitle = '';
                    this.metaTitle = '';
                    this.metaKeywords = '';
                    this.viewCreatedAt = '';
                    this.loading = true;

                    this.viewModal.show();

                    axios.get(`/admin/categories/show/${id}`)
                        .then(response => {
                            const category = response.data;
                            this.viewTitle = category.title || 'N/A';
                            this.metaTitle = category.meta_title || 'N/A';
                            this.metaKeywords = category.meta_keywords || 'N/A';
                            this.viewCreatedAt = category.created_at ? new Date(category.created_at).toISOString()
                                .slice(0, 10) : 'N/A';
                        })
                        .catch(() => {
                            this.viewTitle = 'Error loading category';
                            this.viewCreatedAt = 'N/A';
                        })
                        .finally(() => {
                            this.loading = false;
                        });
                }
            }
        }
    </script>
@endpush
