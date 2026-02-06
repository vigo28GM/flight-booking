@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="text-center mb-5">
                <h1 class="display-4 fw-bold">Welcome to Flight Booking System</h1>
                <p class="lead">Find and book flights with ease</p>
            </div>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Search for Flights</h5>
                    <form id="searchForm">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label for="from" class="form-label">From</label>
                                <input type="text" class="form-control" id="from" placeholder="City or airport code">
                            </div>
                            <div class="col-md-5">
                                <label for="to" class="form-label">To</label>
                                <input type="text" class="form-control" id="to" placeholder="City or airport code">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" class="btn btn-primary w-100" id="searchBtn">Search</button>
                            </div>
                        </div>
                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label for="date" class="form-label">Date</label>
                                <input type="date" class="form-control" id="date">
                            </div>
                        </div>
                    </form>
                    
                    <div id="searchResults" class="mt-4" style="display: none;">
                        <h5>Available Flights</h5>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Flight</th>
                                        <th>From</th>
                                        <th>To</th>
                                        <th>Departure</th>
                                        <th>Arrival</th>
                                        <th>Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="resultsBody">
                                    <!-- Results will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <h5 class="card-title">Manage Flights</h5>
                            <p class="card-text">Add, edit, or remove flights from the system</p>
                            <a href="{{ route('flights.index') }}" class="btn btn-outline-primary">View Flights</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <h5 class="card-title">Manage Airports</h5>
                            <p class="card-text">Add or update airport information</p>
                            <a href="{{ route('airports.index') }}" class="btn btn-outline-primary">View Airports</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <h5 class="card-title">Manage Bookings</h5>
                            <p class="card-text">View and manage flight bookings</p>
                            <a href="{{ route('bookings.index') }}" class="btn btn-outline-primary">View Bookings</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('searchBtn').addEventListener('click', function() {
    const from = document.getElementById('from').value;
    const to = document.getElementById('to').value;
    const date = document.getElementById('date').value;
    
    if (!from && !to) {
        alert('Please enter at least a departure or destination city/airport');
        return;
    }
    
    // Make AJAX request to search flights
    fetch('{{ route('flights.search') }}' + '?' + new URLSearchParams({
        from: from,
        to: to,
        date: date
    }))
    .then(response => response.json())
    .then(data => {
        const resultsBody = document.getElementById('resultsBody');
        resultsBody.innerHTML = '';
        
        if (data.length === 0) {
            resultsBody.innerHTML = '<tr><td colspan="7" class="text-center">No flights found</td></tr>';
        } else {
            data.forEach(flight => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${flight.flight_number}</td>
                    <td>${flight.departure_airport.city} (${flight.departure_airport.code})</td>
                    <td>${flight.arrival_airport.city} (${flight.arrival_airport.code})</td>
                    <td>${new Date(flight.departure_time).toLocaleString()}</td>
                    <td>${new Date(flight.arrival_time).toLocaleString()}</td>
                    <td>$${parseFloat(flight.price).toFixed(2)}</td>
                    <td>
                        <a href="/book-flight/${flight.id}" class="btn btn-sm btn-success">Book</a>
                    </td>
                `;
                resultsBody.appendChild(row);
            });
        }
        
        document.getElementById('searchResults').style.display = 'block';
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while searching for flights');
    });
});
</script>
@endsection