@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">All Registrations</h4>
                    <div class="filters">
                        <select id="statusFilter" class="form-select form-select-sm">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="waitlist">Waiting List</option>
                        </select>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Event</th>
                                    <th>Event Date</th>
                                    <th>Registration Time</th>
                                    <th>Status</th>
                                    <th>Payment Status</th>
                                    <th>Attendance</th>
                                    <th>Notes</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                            {{-- In the table body --}}
@foreach($registrations as $registration)
    <tr data-status="{{ $registration->status }}">
        <td>{{ $registration->user->name ?? 'User not found' }}</td>
        <td>
            @if($registration->event)
                <a href="{{ route('events.show', $registration->event) }}">
                    {{ $registration->event->title }}
                </a>
            @else
                <span class="text-muted">Event not found</span>
            @endif
        </td>
        <td>
            @if($registration->event && $registration->event->date)
                {{ $registration->event->date->format('M d, Y H:i') }}
            @else
                <span class="text-muted">Date not set</span>
            @endif
        </td>
        <td>
            @if($registration->registration_date)
                {{ $registration->registration_date->format('M d, Y H:i') }}
            @else
                <span class="text-muted">N/A</span>
            @endif
        </td>
       
                                        <td>
                                            <form action="{{ route('registrations.update-status', $registration) }}" method="POST" class="d-inline">
                                                @csrf
                                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                    <option value="pending" {{ $registration->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="confirmed" {{ $registration->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                                    <option value="cancelled" {{ $registration->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                    <option value="waitlist" {{ $registration->status === 'waitlist' ? 'selected' : '' }}>Waiting List</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="{{ route('registrations.update-payment-status', $registration) }}" method="POST" class="d-inline">
                                                @csrf
                                                <select name="payment_status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                    <option value="pending" {{ $registration->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="paid" {{ $registration->payment_status === 'paid' ? 'selected' : '' }}>Paid</option>
                                                    <option value="refunded" {{ $registration->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                                                    <option value="cancelled" {{ $registration->payment_status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            @if($registration->has_attended)
                                                <span class="badge bg-success">Checked In</span>
                                            @else
                                                <span class="badge bg-secondary">Not Checked In</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($registration->notes)
                                                <span title="{{ $registration->notes }}">{{ Str::limit($registration->notes, 30) }}</span>
                                            @else
                                                <span class="text-muted">No notes</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('registrations.show', $registration) }}" class="btn btn-info">View</a>
                                                <a href="{{ route('registrations.edit', $registration) }}" class="btn btn-warning">Edit</a>
                                                
                                                @if(!$registration->has_attended)
                                                    <form action="{{ route('attendances.check-in', $registration) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success">Check In</button>
                                                    </form>
                                                @else
                                                    <form action="{{ route('attendances.check-out', $registration) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-warning">Check Out</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $registrations->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('statusFilter').addEventListener('change', function() {
    const status = this.value;
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        if (!status || row.getAttribute('data-status') === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>
@endsection