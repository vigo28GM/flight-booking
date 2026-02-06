@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3>Flight Details</h3>
                <div>
                    <a href="{{ route('flights.edit', $flight->id) }}" class="btn btn-warning">Edit</a>
                    <a href="{{ route('flights.index') }}" class="btn btn-secondary">Back to Flights</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Flight Number:</th>
                        <td>{{ $flight->flight_number }}</td>
                    </tr>
                    <tr>
                        <th>From:</th>
                        <td>{{ $flight->departureAirport->city }} ({{ $flight->departureAirport->code }})<br>
                            <small>{{ $flight->departureAirport->name }}</small>
                        </td>
                    </tr>
                    <tr>
                        <th>To:</th>
                        <td>{{ $flight->arrivalAirport->city }} ({{ $flight->arrivalAirport->code }})<br>
                            <small>{{ $flight->arrivalAirport->name }}</small>
                        </td>
                    </tr>
                    <tr>
                        <th>Departure:</th>
                        <td>{{ $flight->departure_time->format('M d, Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Arrival:</th>
                        <td>{{ $flight->arrival_time->format('M d, Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Duration:</th>
                        <td>{{ intval($flight->duration_minutes / 60) }}h {{ $flight->duration_minutes % 60 }}m</td>
                    </tr>
                    <tr>
                        <th>Airline:</th>
                        <td>{{ $flight->airline }}</td>
                    </tr>
                    <tr>
                        <th>Available Seats:</th>
                        <td>{{ $flight->available_seats }}</td>
                    </tr>
                    <tr>
                        <th>Price:</th>
                        <td>${{ number_format($flight->price, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td><span class="badge bg-{{ $flight->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($flight->status) }}</span></td>
                    </tr>
                </table>

                <div class="mt-4">
                    <a href="{{ route('bookings.createForFlight', $flight->id) }}" class="btn btn-success">Book This Flight</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection