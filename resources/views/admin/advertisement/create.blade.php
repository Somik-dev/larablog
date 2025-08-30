@extends('admin.layouts.app')
@section('title', $title)

@push('css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
@endpush

@section('content')
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{ $title }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Add {{ $title }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <!-- Card Start -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Create {{ $title }}</h3>
                        </div>

                        <!-- Form Start -->
                        <form id="advertisement-form" method="POST" action="{{ route('admin.advertisement.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">

                                <!-- Name -->
                                <div class="form-group mb-3">
                                    <label for="name">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}">
                                </div>

                                <!-- Link -->
                                <div class="form-group mb-3">
                                    <label for="link">Link</label>
                                    <input type="text" class="form-control" id="link" name="link" value="{{ old('link') }}" placeholder="Enter banner link">
                                </div>

                                <!-- Image Upload -->
                                <div class="form-group mb-3">
                                    <label for="img">Advertisement Image <span class="text-danger">(970x90 px)</span></label>
                                    <input type="file" class="form-control" id="img" name="img" accept="image/*">
                                    <div class="mt-2">
                                        <img id="img-preview" src="#" alt="Image Preview" class="img-fluid rounded" style="max-width: 300px; display: none;">
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="form-group mb-3">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                                        <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                                    </select>
                                </div>

                            </div>

                            <!-- Submit Buttons -->
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <button type="reset" class="btn btn-secondary">Reset</button>
                            </div>
                        </form>
                        <!-- /.Form End -->
                    </div>
                    <!-- /.Card End -->
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- JS Logic -->
    <script>
        $(document).ready(function () {
            // Toastr Default Options
            toastr.options = {
                closeButton: true,
                progressBar: true,
                positionClass: "toast-bottom-right",
                timeOut: "3000"
            };

            // Image preview
            $('#img').on('change', function (event) {
                const file = event.target.files[0];
                const reader = new FileReader();

                reader.onload = function (e) {
                    $('#img-preview').attr('src', e.target.result).show();
                };

                if (file) {
                    reader.readAsDataURL(file);
                } else {
                    $('#img-preview').hide();
                }
            });

            // Reset image preview
            $('#advertisement-form').on('reset', function () {
                $('#img-preview').attr('src', '#').hide();
                $('.text-danger').remove();
            });

            // AJAX Form Submit
            $('#advertisement-form').on('submit', function (e) {
                e.preventDefault();

                const form = $(this);
                const formData = new FormData(this);

                $.ajax({
                    url: form.attr('action'),
                    method: form.attr('method'),
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (res) {
                        if (res.success) {
                            toastr.success(res.success);
                            form.trigger('reset');
                            $('.text-danger').remove();
                        }
                    },
                    error: function (xhr) {
                        $('.text-danger').remove();

                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            for (let key in errors) {
                                const error = `<div class="text-danger">${errors[key][0]}</div>`;
                                $(`[name="${key}"]`).after(error);
                            }
                            toastr.error('Please fix the errors and try again.');
                        } else {
                            toastr.error('An unexpected error occurred.');
                        }
                    }
                });
            });

            // Session-based toast (e.g., for redirect success)
            @if(session('success'))
                toastr.success("{{ session('success') }}");
            @endif

            @if(session('error'))
                toastr.error("{{ session('error') }}");
            @endif
        });
    </script>
@endpush

