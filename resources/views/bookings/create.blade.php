@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3>Create Booking</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('bookings.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="user_id" class="form-label">User</label>
                        <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                            <option value="">Select User</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="flight_id" class="form-label">Flight</label>
                        <select class="form-select @error('flight_id') is-invalid @enderror" id="flight_id" name="flight_id" required>
                            <option value="">Select Flight</option>
                            @foreach($flights as $flight)
                                <option value="{{ $flight->id }}" {{ old('flight_id') == $flight->id ? 'selected' : '' }}>
                                    {{ $flight->flight_number }} - {{ $flight->departureAirport->city }} to {{ $flight->arrivalAirport->city }}
                                </option>
                            @endforeach
                        </select>
                        @error('flight_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="passenger_count" class="form-label">Number of Passengers</label>
                        <input type="number" class="form-control @error('passenger_count') is-invalid @enderror" id="passenger_count" name="passenger_count" value="{{ old('passenger_count', 1) }}" min="1" max="9" required>
                        @error('passenger_count')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="total_price" class="form-label">Total Price ($)</label>
                        <input type="number" class="form-control @error('total_price') is-invalid @enderror" id="total_price" name="total_price" value="{{ old('total_price') }}" min="0" step="0.01" required>
                        @error('total_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="confirmed" {{ old('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <h5 class="mt-4">Passenger Details</h5>
                    <div id="passenger-details">
                        <!-- Passenger details will be added dynamically -->
                    </div>
                    <button type="button" class="btn btn-secondary" id="add-passenger">Add Passenger</button>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Create Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let passengerCount = 0;

document.getElementById('add-passenger').addEventListener('click', function() {
    const count = parseInt(document.getElementById('passenger_count').value) || 1;
    
    // Clear existing passenger forms
    document.getElementById('passenger-details').innerHTML = '';
    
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
        document.getElementById('passenger-details').appendChild(passengerDiv);
    }
});

// Initialize with one passenger form
document.getElementById('add-passenger').click();
</script>
@endsection