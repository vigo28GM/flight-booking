@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Flights</h1>
    <a href="{{ route('flights.create') }}" class="btn btn-primary">Add New Flight</a>
</div>

@if($flights->count())
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Flight Number</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Departure</th>
                    <th>Arrival</th>
                    <th>Airline</th>
                    <th>Available Seats</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($flights as $flight)
                <tr>
                    <td>{{ $flight->flight_number }}</td>
                    <td>{{ $flight->departureAirport->city }} ({{ $flight->departureAirport->code }})</td>
                    <td>{{ $flight->arrivalAirport->city }} ({{ $flight->arrivalAirport->code }})</td>
                    <td>{{ $flight->departure_time->format('M d, Y H:i') }}</td>
                    <td>{{ $flight->arrival_time->format('M d, Y H:i') }}</td>
                    <td>{{ $flight->airline }}</td>
                    <td>{{ $flight->available_seats }}</td>
                    <td>${{ number_format($flight->price, 2) }}</td>
                    <td><span class="badge bg-{{ $flight->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($flight->status) }}</span></td>
                    <td>
                        <a href="{{ route('flights.show', $flight->id) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('flights.edit', $flight->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form method="POST" action="{{ route('flights.destroy', $flight->id) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $flights->links() }}
@else
    <div class="alert alert-info">
        No flights found. <a href="{{ route('flights.create') }}">Create the first flight</a>.
    </div>
@endif
@endsection