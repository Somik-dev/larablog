@extends('admin.layouts.app')

@push('css')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Toastr CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
@endpush

@section('title', isset($policy) ? 'Edit Privacy Policy' : 'Create Privacy Policy')

@section('content')
    <!-- Page Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{ isset($policy) ? 'Edit Privacy & Policy' : 'Create Privacy & Policy' }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Privacy & Policy</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">{{ isset($policy) ? 'Update Policy' : 'Create Policy' }}</h3>
                </div>

                <form id="privacyForm">
                    <div class="card-body">
                        <!-- Name -->
                        <div class="form-group">
                            <label for="name">Name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control"
                                value="{{ old('name', $policy->name ?? '') }}" placeholder="Enter name" required>
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="5">{{ old('description', $policy->description ?? '') }}</textarea>
                        </div>

                        <!-- Meta Title -->
                        <div class="form-group">
                            <label for="meta_title">Meta Title</label>
                            <input type="text" id="meta_title" name="meta_title" class="form-control"
                                value="{{ old('meta_title', $policy->meta_title ?? '') }}" placeholder="Enter meta title">
                        </div>

                        <!-- Meta Description -->
                        <div class="form-group">
                            <label for="meta_desc">Meta Description</label>
                            <input type="text" id="meta_desc" name="meta_desc" class="form-control"
                                value="{{ old('meta_desc', $policy->meta_desc ?? '') }}"
                                placeholder="Enter meta description">
                        </div>

                        <!-- Meta Keywords (Select2) -->
                        @php
                            $keywords = old('meta_keywords');
                            if (is_null($keywords)) {
                                $keywords =
                                    isset($policy) && $policy->meta_keywords
                                        ? explode(',', $policy->meta_keywords)
                                        : [];
                            }
                        @endphp
                        <div class="form-group">
                            <label for="meta_keywords">Meta Keywords</label>
                            <select name="meta_keywords[]" id="meta_keywords" class="form-control" multiple>
                                @foreach ($keywords as $keyword)
                                    <option value="{{ trim($keyword) }}" selected>{{ trim($keyword) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="card-footer">
                        <button type="submit" id="submitBtn" class="btn btn-primary">
                            <span class="spinner-border spinner-border-sm d-none me-1" role="status"
                                aria-hidden="true"></span>
                            <span class="btn-text">{{ isset($policy) ? 'Update' : 'Save' }}</span>
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- JS libraries -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

    <script>
        let ckEditorInstance;

        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: 'toast-top-right',
            timeOut: 3000
        };

        document.addEventListener('DOMContentLoaded', () => {
            // Initialize Select2
            $('#meta_keywords').select2({
                tags: true,
                tokenSeparators: [','],
                placeholder: 'Enter or select keywords',
                width: '100%'
            });

            // Initialize CKEditor
            ClassicEditor
                .create(document.querySelector('#description'))
                .then(editor => ckEditorInstance = editor)
                .catch(console.error);

            // Handle Form Submit
            const form = document.getElementById('privacyForm');
            const submitBtn = document.getElementById('submitBtn');
            const spinner = submitBtn.querySelector('.spinner-border');
            const btnText = submitBtn.querySelector('.btn-text');

            form.addEventListener('submit', async function(e) {
                e.preventDefault();

                const formData = {
                    name: document.getElementById('name').value,
                    description: ckEditorInstance.getData(),
                    meta_title: document.getElementById('meta_title').value,
                    meta_desc: document.getElementById('meta_desc').value,
                    meta_keywords: $('#meta_keywords').val()
                };

                const isUpdate = {{ isset($policy) ? 'true' : 'false' }};
                const url = isUpdate ?
                    "{{ route('admin.privacy-policy.update', $policy->id ?? 0) }}" :
                    "{{ route('admin.privacy-policy.store') }}";
                const method = isUpdate ? 'PUT' : 'POST';

                // 🔒 Disable button + Show spinner
                submitBtn.disabled = true;
                spinner.classList.remove('d-none');
                btnText.textContent = isUpdate ? 'Updating...' : 'Saving...';

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-HTTP-Method-Override': method
                        },
                        body: JSON.stringify(formData)
                    });

                    const data = await response.json();

                    if (response.ok) {
                        toastr.success(data.message || 'Saved successfully!');
                        if (!isUpdate) {
                            form.reset();
                            $('#meta_keywords').val(null).trigger('change');
                            ckEditorInstance.setData('');
                        }
                    } else {
                        toastr.error(data?.message || 'Failed to save.');
                        console.error(data?.errors || {});
                    }
                } catch (error) {
                    toastr.error('An unexpected error occurred.');
                    console.error(error);
                } finally {
                    // 🔓 Enable button + Hide spinner
                    submitBtn.disabled = false;
                    spinner.classList.add('d-none');
                    btnText.textContent = isUpdate ? 'Update' : 'Save';
                }
            });

        });
    </script>
@endpush
