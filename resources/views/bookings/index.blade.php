@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Bookings</h1>
    <a href="{{ route('bookings.create') }}" class="btn btn-primary">Add New Booking</a>
</div>

@if($bookings->count())
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Passenger Count</th>
                    <th>Flight</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td><strong>{{ $booking->booking_reference }}</strong></td>
                    <td>{{ $booking->passenger_count }}</td>
                    <td>{{ $booking->flight->flight_number }}</td>
                    <td>{{ $booking->flight->departureAirport->city }} ({{ $booking->flight->departureAirport->code }})</td>
                    <td>{{ $booking->flight->arrivalAirport->city }} ({{ $booking->flight->arrivalAirport->code }})</td>
                    <td>${{ number_format($booking->total_price, 2) }}</td>
                    <td><span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : 'warning' }}">{{ ucfirst($booking->status) }}</span></td>
                    <td>
                        <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('bookings.destroy', $booking->id) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Cancel</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $bookings->links() }}
@else
    <div class="alert alert-info">
        No bookings found. <a href="{{ route('bookings.create') }}">Create the first booking</a>.
    </div>
@endif
@endsection