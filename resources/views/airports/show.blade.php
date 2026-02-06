@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3>Airport Details</h3>
                <div>
                    <a href="{{ route('airports.edit', $airport->id) }}" class="btn btn-warning">Edit</a>
                    <a href="{{ route('airports.index') }}" class="btn btn-secondary">Back to Airports</a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Name:</th>
                        <td>{{ $airport->name }}</td>
                    </tr>
                    <tr>
                        <th>Code:</th>
                        <td><strong>{{ $airport->code }}</strong></td>
                    </tr>
                    <tr>
                        <th>City:</th>
                        <td>{{ $airport->city }}</td>
                    </tr>
                    <tr>
                        <th>Country:</th>
                        <td>{{ $airport->country }}</td>
                    </tr>
                    <tr>
                        <th>Coordinates:</th>
                        <td>{{ $airport->latitude }}, {{ $airport->longitude }}</td>
                    </tr>
                </table>

                <div class="mt-4">
                    <h5>Flights from this airport:</h5>
                    @if($airport->departingFlights->count() > 0)
                        <ul class="list-group">
                            @foreach($airport->departingFlights as $flight)
                                <li class="list-group-item">
                                    <a href="{{ route('flights.show', $flight->id) }}">{{ $flight->flight_number }}</a> 
                                    to {{ $flight->arrivalAirport->city }} ({{ $flight->arrivalAirport->code }})
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">No departing flights scheduled.</p>
                    @endif

                    <h5 class="mt-3">Flights to this airport:</h5>
                    @if($airport->arrivingFlights->count() > 0)
                        <ul class="list-group">
                            @foreach($airport->arrivingFlights as $flight)
                                <li class="list-group-item">
                                    <a href="{{ route('flights.show', $flight->id) }}">{{ $flight->flight_number }}</a> 
                                    from {{ $flight->departureAirport->city }} ({{ $flight->departureAirport->code }})
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">No arriving flights scheduled.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection