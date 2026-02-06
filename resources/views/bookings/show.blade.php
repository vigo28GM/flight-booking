@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3>Booking Details</h3>
                <div>
                    <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-warning">Edit</a>
                    <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Back to Bookings</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Booking Reference:</th>
                        <td><strong>{{ $booking->booking_reference }}</strong></td>
                    </tr>
                    <tr>
                        <th>User:</th>
                        <td>{{ $booking->user->name ?? 'N/A' }} ({{ $booking->user->email ?? 'N/A' }})</td>
                    </tr>
                    <tr>
                        <th>Flight:</th>
                        <td>{{ $booking->flight->flight_number }}</td>
                    </tr>
                    <tr>
                        <th>Route:</th>
                        <td>{{ $booking->flight->departureAirport->city }} ({{ $booking->flight->departureAirport->code }}) 
                            to {{ $booking->flight->arrivalAirport->city }} ({{ $booking->flight->arrivalAirport->code }})</td>
                    </tr>
                    <tr>
                        <th>Departure:</th>
                        <td>{{ $booking->flight->departure_time->format('M d, Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Arrival:</th>
                        <td>{{ $booking->flight->arrival_time->format('M d, Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Passenger Count:</th>
                        <td>{{ $booking->passenger_count }}</td>
                    </tr>
                    <tr>
                        <th>Total Price:</th>
                        <td>${{ number_format($booking->total_price, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td><span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : 'warning' }}">{{ ucfirst($booking->status) }}</span></td>
                    </tr>
                </table>

                <h5 class="mt-4">Passenger Details</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($booking->passenger_details as $passenger)
                                <tr>
                                    <td>{{ $passenger['first_name'] }} {{ $passenger['last_name'] }}</td>
                                    <td>{{ $passenger['email'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection