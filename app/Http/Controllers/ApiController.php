<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ApiController extends Controller
{
    /**
     * Get all markers (security posts, clinics, emergency points)
     */
    public function locations()
    {
        $locations = Location::all();
        return response()->json([
            'status' => 'success',
            'data' => $locations
        ]);
    }

    /**
     * Submit a new safety report from a user
     */
    public function submitReport(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'type' => 'required|string',
            'description' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $report = Report::create([
            'user_id' => $request->user_id,
            'type' => $request->type,
            'description' => $request->description,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'user_agent' => $request->userAgent(),
            'reported_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Report submitted successfully.',
            'data' => $report
        ], 201);
    }
}
