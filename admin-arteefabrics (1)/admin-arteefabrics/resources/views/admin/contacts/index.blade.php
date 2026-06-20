@include('header')
<div class="mb-3">
    <h1>Contact</h1>
</div>
<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-1">Contact Messages</h5>
        <p class="text-muted small mb-0">
            Manage contact messages submitted through the website.
        </p>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th>Received At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $contact)
                    <tr>
                        <td>{{ $contact->name }}</td>
                        <td><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td>
                        <td><a href="tel:+{{ $contact->phone }}">{{ $contact->phone }}</a></td>
                        <td>{{ Str::limit($contact->message, 50) }}</td>
                        <td>
                            <small class="text-muted">
                                {{ $contact->created_at->format('M d, Y H:i') }}
                            </small>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <i class="bi bi-info-circle display-1 text-muted"></i>
                            <p class="mt-3 mb-1 fw-semibold">No contact messages found</p>
                            <small class="text-muted">You can manage contact messages here.</small>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($contacts->hasPages())
    <div class="card-footer bg-white">
        {{ $contacts->links() }}
    </div>
    @endif
</div>
@include('footer')