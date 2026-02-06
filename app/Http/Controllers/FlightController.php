<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class FlightController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $flights = Flight::with(['departureAirport', 'arrivalAirport'])->paginate(10);
        return view('flights.index', compact('flights'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $airports = \App\Models\Airport::all();
        return view('flights.create', compact('airports'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'flight_number' => 'required|string|unique:flights,flight_number',
            'departure_airport_id' => 'required|exists:airports,id',
            'arrival_airport_id' => 'required|exists:airports,id',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'airline' => 'required|string',
            'available_seats' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        Flight::create($validated);

        return redirect()->route('flights.index')->with('success', 'Flight created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $flight = Flight::with(['departureAirport', 'arrivalAirport'])->findOrFail($id);
        return view('flights.show', compact('flight'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $flight = Flight::findOrFail($id);
        $airports = \App\Models\Airport::all();
        return view('flights.edit', compact('flight', 'airports'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $flight = Flight::findOrFail($id);

        $validated = $request->validate([
            'flight_number' => 'required|string|unique:flights,flight_number,'.$id,
            'departure_airport_id' => 'required|exists:airports,id',
            'arrival_airport_id' => 'required|exists:airports,id',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'airline' => 'required|string',
            'available_seats' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $flight->update($validated);

        return redirect()->route('flights.index')->with('success', 'Flight updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $flight = Flight::findOrFail($id);
        $flight->delete();

        return redirect()->route('flights.index')->with('success', 'Flight deleted successfully.');
    }

    /**
     * Search for flights
     */
    public function search(Request $request): JsonResponse
    {
        $query = Flight::query();

        if ($request->has('from')) {
            $query->whereHas('departureAirport', function ($q) use ($request) {
                $q->where('city', 'LIKE', '%' . $request->from . '%')
                  ->orWhere('code', 'LIKE', '%' . $request->from . '%');
            });
        }

        if ($request->has('to')) {
            $query->whereHas('arrivalAirport', function ($q) use ($request) {
                $q->where('city', 'LIKE', '%' . $request->to . '%')
                  ->orWhere('code', 'LIKE', '%' . $request->to . '%');
            });
        }

        if ($request->has('date')) {
            $query->whereDate('departure_time', $request->date);
        }

        $flights = $query->with(['departureAirport', 'arrivalAirport'])->get();

        return response()->json($flights);
    }
}
