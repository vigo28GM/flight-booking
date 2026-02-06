@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3>Book Flight: {{ $flight->flight_number }}</h3>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h5>Flight Details</h5>
                    <table class="table table-borderless">
                        <tr>
                            <th>Flight Number:</th>
                            <td>{{ $flight->flight_number }}</td>
                        </tr>
                        <tr>
                            <th>Route:</th>
                            <td>{{ $flight->departureAirport->city }} ({{ $flight->departureAirport->code }}) 
                                to {{ $flight->arrivalAirport->city }} ({{ $flight->arrivalAirport->code }})</td>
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
                            <th>Airline:</th>
                            <td>{{ $flight->airline }}</td>
                        </tr>
                        <tr>
                            <th>Available Seats:</th>
                            <td>{{ $flight->available_seats }}</td>
                        </tr>
                        <tr>
                            <th>Price per Seat:</th>
                            <td>${{ number_format($flight->price, 2) }}</td>
                        </tr>
                    </table>
                </div>

                <form action="{{ route('bookings.storeForFlight', $flight->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="passenger_count" class="form-label">Number of Passengers</label>
                        <input type="number" class="form-control @error('passenger_count') is-invalid @enderror" id="passenger_count" name="passenger_count" value="{{ old('passenger_count', 1) }}" min="1" max="{{ $flight->available_seats }}" required>
                        <div class="form-text">Maximum available seats: {{ $flight->available_seats }}</div>
                        @error('passenger_count')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <h5 class="mt-4">Passenger Details</h5>
                    <div id="passenger-details">
                        <!-- Passenger details will be added dynamically -->
                    </div>
                    <button type="button" class="btn btn-secondary" id="add-passenger">Add Passenger Fields</button>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="{{ route('flights.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-success">Complete Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const passengerCountInput = document.getElementById('passenger_count');
    const passengerDetailsContainer = document.getElementById('passenger-details');
    const addPassengerBtn = document.getElementById('add-passenger');

    function updatePassengerForms() {
        const count = parseInt(passengerCountInput.value) || 1;
        
        // Clear existing passenger forms
        passengerDetailsContainer.innerHTML = '';
        
        // Create forms for each passenger
        for (let i = 0; i < count; i++) {
            const passengerDiv = document.createElement('div');
            passengerDiv.className = 'passenger-form border p-3 mb-3';
            passengerDiv.innerHTML = `
                <h6>Passenger ${i + 1}</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="passenger_details_${i}_first_name" class="form-label">First Name</label>
                            <input type="text" class="form-control" name="passenger_details[${i}][first_name]" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="passenger_details_${i}_last_name" class="form-label">Last Name</label>
                            <input type="text" class="form-control" name="passenger_details[${i}][last_name]" required>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="passenger_details_${i}_email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="passenger_details[${i}][email]" required>
                </div>
            `;
            passengerDetailsContainer.appendChild(passengerDiv);
        }
    }

    // Initialize with one passenger form
    updatePassengerForms();

    // Add event listener to update passenger forms when count changes
    passengerCountInput.addEventListener('change', updatePassengerForms);
    addPassengerBtn.addEventListener('click', updatePassengerForms);
});
</script>
@endsection