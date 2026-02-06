@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3>Edit Flight</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('flights.update', $flight->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="flight_number" class="form-label">Flight Number</label>
                        <input type="text" class="form-control @error('flight_number') is-invalid @enderror" id="flight_number" name="flight_number" value="{{ old('flight_number', $flight->flight_number) }}" required>
                        @error('flight_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="departure_airport_id" class="form-label">Departure Airport</label>
                                <select class="form-select @error('departure_airport_id') is-invalid @enderror" id="departure_airport_id" name="departure_airport_id" required>
                                    <option value="">Select Departure Airport</option>
                                    @foreach($airports as $airport)
                                        <option value="{{ $airport->id }}" {{ old('departure_airport_id', $flight->departure_airport_id) == $airport->id ? 'selected' : '' }}>
                                            {{ $airport->city }} ({{ $airport->code }}) - {{ $airport->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('departure_airport_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="arrival_airport_id" class="form-label">Arrival Airport</label>
                                <select class="form-select @error('arrival_airport_id') is-invalid @enderror" id="arrival_airport_id" name="arrival_airport_id" required>
                                    <option value="">Select Arrival Airport</option>
                                    @foreach($airports as $airport)
                                        <option value="{{ $airport->id }}" {{ old('arrival_airport_id', $flight->arrival_airport_id) == $airport->id ? 'selected' : '' }}>
                                            {{ $airport->city }} ({{ $airport->code }}) - {{ $airport->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('arrival_airport_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="departure_time" class="form-label">Departure Time</label>
                                <input type="datetime-local" class="form-control @error('departure_time') is-invalid @enderror" id="departure_time" name="departure_time" value="{{ old('departure_time', $flight->departure_time->format('Y-m-d\\TH:i')) }}" required>
                                @error('departure_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="arrival_time" class="form-label">Arrival Time</label>
                                <input type="datetime-local" class="form-control @error('arrival_time') is-invalid @enderror" id="arrival_time" name="arrival_time" value="{{ old('arrival_time', $flight->arrival_time->format('Y-m-d\\TH:i')) }}" required>
                                @error('arrival_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="airline" class="form-label">Airline</label>
                        <input type="text" class="form-control @error('airline') is-invalid @enderror" id="airline" name="airline" value="{{ old('airline', $flight->airline) }}" required>
                        @error('airline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="available_seats" class="form-label">Available Seats</label>
                                <input type="number" class="form-control @error('available_seats') is-invalid @enderror" id="available_seats" name="available_seats" value="{{ old('available_seats', $flight->available_seats) }}" min="0" required>
                                @error('available_seats')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="price" class="form-label">Price ($)</label>
                                <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $flight->price) }}" min="0" step="0.01" required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="scheduled" {{ old('status', $flight->status) === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                            <option value="active" {{ old('status', $flight->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="delayed" {{ old('status', $flight->status) === 'delayed' ? 'selected' : '' }}>Delayed</option>
                            <option value="cancelled" {{ old('status', $flight->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('flights.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Flight</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection