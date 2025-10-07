<?php

namespace App\Http\Controllers;

use App\Models\RoadTrip;
use Illuminate\Http\Request;

class RoadTripController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(RoadTrip::where('is_public', true)->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_public' => 'sometimes|boolean',
        ]);

        // Note: For now, we hardcode a user_id for testing
        $validated['user_id'] = 1;

        $roadTrip = RoadTrip::create($validated);

        return response()->json($roadTrip, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(RoadTrip $roadTrip)
    {
        // Load the waypoints relationship and return the whole trip object
        return response()->json($roadTrip->load('waypoints'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RoadTrip $roadTrip)
    {
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after_or_equal:start_date',
            'is_public' => 'sometimes|boolean',
        ]);

        $roadTrip->update($validated);

        return response()->json($roadTrip);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RoadTrip $roadTrip)
    {
        $roadTrip->delete();

        return response()->json(null, 204);
    }
}