@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3>Edit Booking</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="user_id" class="form-label">User</label>
                        <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id" required>
                            <option value="">Select User</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id', $booking->user_id) == $user->id ? 'selected' : '' }}>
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
                                <option value="{{ $flight->id }}" {{ old('flight_id', $booking->flight_id) == $flight->id ? 'selected' : '' }}>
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
                        <input type="number" class="form-control @error('passenger_count') is-invalid @enderror" id="passenger_count" name="passenger_count" value="{{ old('passenger_count', $booking->passenger_count) }}" min="1" max="9" required>
                        @error('passenger_count')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="total_price" class="form-label">Total Price ($)</label>
                        <input type="number" class="form-control @error('total_price') is-invalid @enderror" id="total_price" name="total_price" value="{{ old('total_price', $booking->total_price) }}" min="0" step="0.01" required>
                        @error('total_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="confirmed" {{ old('status', $booking->status) === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="pending" {{ old('status', $booking->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="cancelled" {{ old('status', $booking->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <h5 class="mt-4">Passenger Details</h5>
                    <div id="passenger-details">
                        @foreach($booking->passenger_details as $index => $passenger)
                        <div class="passenger-form border p-3 mb-3">
                            <h6>Passenger {{ $index + 1 }}</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="passenger_details_{{ $index }}_first_name" class="form-label">First Name</label>
                                        <input type="text" class="form-control" name="passenger_details[{{ $index }}][first_name]" value="{{ $passenger['first_name'] }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="passenger_details_{{ $index }}_last_name" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" name="passenger_details[{{ $index }}][last_name]" value="{{ $passenger['last_name'] }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="passenger_details_{{ $index }}_email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="passenger_details[{{ $index }}][email]" value="{{ $passenger['email'] }}" required>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection