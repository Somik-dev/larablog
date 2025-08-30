@extends('admin.layouts.app')

@section('title', 'View Post')

@push('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css" />
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
@endpush

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">Contact Messages</h4>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contact as $index => $c)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->email }}</td>
                    <td>{{ $c->subject }}</td>
                    <td>{{ Str::limit($c->message, 50) }}</td>
                    <td>
                        {{-- Delete Button --}}
                        <form method="POST" action="{{ route('admin.contact.destroy', $c->id) }}" class="delete-form d-inline" data-name="{{ $c->name }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-sm btn-danger delete-btn">Delete</button>
                        </form>

                        {{-- Send Email Button --}}
                        <button type="button" class="btn btn-sm btn-primary mt-1 send-email-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#sendEmailModal"
                            data-id="{{ $c->id }}"
                            data-email="{{ $c->email }}"
                            data-name="{{ $c->name }}">
                            Send Email
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No contact messages found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Bootstrap Send Email Modal -->
<div class="modal fade" id="sendEmailModal" tabindex="-1" aria-labelledby="sendEmailModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('admin.contact.sendEmail') }}">
        @csrf
        <input type="hidden" name="contact_id" id="modal_contact_id">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Send Email</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>Email:</label>
                    <input type="email" class="form-control" id="modal_email" disabled>
                </div>
                <div class="mb-3">
                    <label>Subject:</label>
                    <input type="text" name="subject" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Message:</label>
                    <textarea name="message" class="form-control" rows="5" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Send</button>
            </div>
        </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<!-- Bootstrap Bundle JS (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>


<script>
    // Toastify success
    @if(session('success'))
        Toastify({
            text: "{{ session('success') }}",
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            backgroundColor: "#28a745",
        }).showToast();
    @endif

    // Toastify delete confirmation
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function () {
            const form = this.closest('form');
            const name = form.dataset.name;

            Toastify({
                text: `Delete message from "${name}"? Click to confirm.`,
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

    // Populate modal with contact data
    document.querySelectorAll('.send-email-btn').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('modal_contact_id').value = this.dataset.id;
            document.getElementById('modal_email').value = this.dataset.email;
        });
    });
</script>
@endpush
