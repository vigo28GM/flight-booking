<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AirportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $airports = Airport::paginate(10);
        return view('airports.index', compact('airports'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('airports.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:airports,code',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        Airport::create($validated);

        return redirect()->route('airports.index')->with('success', 'Airport created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): View
    {
        $airport = Airport::with(['departingFlights.arrivalAirport', 'arrivingFlights.departureAirport'])->findOrFail($id);
        return view('airports.show', compact('airport'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id): View
    {
        $airport = Airport::findOrFail($id);
        return view('airports.edit', compact('airport'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $airport = Airport::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:airports,code,'.$id,
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $airport->update($validated);

        return redirect()->route('airports.index')->with('success', 'Airport updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $airport = Airport::findOrFail($id);
        
        // Check if the airport is associated with any flights
        if ($airport->departingFlights()->exists() || $airport->arrivingFlights()->exists()) {
            return redirect()->route('airports.index')->with('error', 'Cannot delete airport that has associated flights.');
        }
        
        $airport->delete();

        return redirect()->route('airports.index')->with('success', 'Airport deleted successfully.');
    }
}
