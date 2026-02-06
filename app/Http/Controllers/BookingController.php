<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Flight;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $bookings = Booking::with(['user', 'flight.departureAirport', 'flight.arrivalAirport'])->paginate(10);
        return view('bookings.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $flights = Flight::with(['departureAirport', 'arrivalAirport'])->get();
        $users = \App\Models\User::all();
        return view('bookings.create', compact('flights', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'flight_id' => 'required|exists:flights,id',
            'passenger_count' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'passenger_details' => 'required|array',
            'passenger_details.*.first_name' => 'required|string',
            'passenger_details.*.last_name' => 'required|string',
            'passenger_details.*.email' => 'required|email',
        ]);

        // Generate unique booking reference
        $bookingReference = strtoupper(Str::random(8));
        
        // Check if flight has enough seats
        $flight = Flight::findOrFail($validated['flight_id']);
        if ($flight->available_seats < $validated['passenger_count']) {
            return redirect()->back()->withErrors(['passenger_count' => 'Not enough seats available on this flight.']);
        }

        $validated['booking_reference'] = $bookingReference;
        
        Booking::create($validated);

        // Update available seats
        $flight->decrement('available_seats', $validated['passenger_count']);

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $booking = Booking::with(['user', 'flight.departureAirport', 'flight.arrivalAirport'])->findOrFail($id);
        return view('bookings.show', compact('booking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $booking = Booking::with(['user', 'flight.departureAirport', 'flight.arrivalAirport'])->findOrFail($id);
        $flights = Flight::with(['departureAirport', 'arrivalAirport'])->get();
        $users = \App\Models\User::all();
        return view('bookings.edit', compact('booking', 'flights', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $booking = Booking::findOrFail($id);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'flight_id' => 'required|exists:flights,id',
            'passenger_count' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|string',
            'passenger_details' => 'required|array',
            'passenger_details.*.first_name' => 'required|string',
            'passenger_details.*.last_name' => 'required|string',
            'passenger_details.*.email' => 'required|email',
        ]);

        $booking->update($validated);

        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $booking = Booking::findOrFail($id);
        
        // Restore available seats
        $flight = $booking->flight;
        $flight->increment('available_seats', $booking->passenger_count);
        
        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully.');
    }

    /**
     * Show the form for creating a booking for a specific flight
     */
    public function createForFlight(Flight $flight): View
    {
        // Check if flight has available seats
        if ($flight->available_seats <= 0) {
            return redirect()->back()->with('error', 'Sorry, there are no available seats on this flight.');
        }
        
        return view('bookings.create-for-flight', compact('flight'));
    }

    /**
     * Store a booking for a specific flight
     */
    public function storeForFlight(Request $request, Flight $flight): RedirectResponse
    {
        $validated = $request->validate([
            'passenger_count' => 'required|integer|min:1|max:9',
            'passenger_details' => 'required|array',
            'passenger_details.*.first_name' => 'required|string|max:255',
            'passenger_details.*.last_name' => 'required|string|max:255',
            'passenger_details.*.email' => 'required|email|max:255',
        ]);

        // Check if flight has enough seats
        if ($flight->available_seats < $validated['passenger_count']) {
            return redirect()->back()->withErrors(['passenger_count' => 'Not enough seats available on this flight.']);
        }

        // Calculate total price
        $totalPrice = $flight->price * $validated['passenger_count'];

        // Generate unique booking reference
        $bookingReference = strtoupper(Str::random(8));

        // Create booking (assuming user_id is retrieved from authenticated user)
        $booking = Booking::create([
            'user_id' => auth()->id() ?? 1, // Using first user if not authenticated
            'flight_id' => $flight->id,
            'booking_reference' => $bookingReference,
            'passenger_count' => $validated['passenger_count'],
            'total_price' => $totalPrice,
            'passenger_details' => $validated['passenger_details'],
        ]);

        // Update available seats
        $flight->decrement('available_seats', $validated['passenger_count']);

        return redirect()->route('bookings.show', $booking->id)->with('success', 'Flight booked successfully!');
    }
}
