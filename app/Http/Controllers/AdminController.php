<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Carbon\Carbon;

class AdminController extends Controller
{
    private $firestore;

    public function __construct()
    {
        $factory = (new Factory)
            ->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));

        // Initialize Cloud Firestore
        $this->firestore = $factory->createFirestore()->database();
    }

    public function dashboard()
    {
        // 1. Fetch Static Locations from MySQL
        $totalLocations = Location::count();

        // 2. Fetch "reports" collection from Firestore
        $reportsRef = $this->firestore->collection('reports');
        $documents = $reportsRef->documents();

        $incidents = [];
        $totalReportsToday = 0;
        $unresolvedIncidents = 0;
        $today = Carbon::today()->toDateString();

        foreach ($documents as $document) {
            if ($document->exists()) {
                $data = $document->data();
                $id = $document->id();
                
                // Aligning with fields in image_730cfd.png
                $incidents[$id] = [
                    'reporter' => $data['username'] ?? 'User_' . substr($id, 0, 5),
                    'category' => $data['type'] ?? 'General',
                    'incident_details' => $data['description'] ?? 'No detail',
                    'timestamp' => $data['time'] ?? 'N/A',
                    'location_string' => $data['location'] ?? 'Unknown',
                    'latitude' => $data['latitude'] ?? null,
                    'longitude' => $data['longitude'] ?? null,
                    'status' => $data['status'] ?? 'unresolved'
                ];

                // Stats calculation
                if (isset($data['time']) && str_contains($data['time'], $today)) {
                    $totalReportsToday++;
                }
                if (!isset($data['status']) || $data['status'] === 'unresolved') {
                    $unresolvedIncidents++;
                }
            }
        }

        return view('admin.dashboard', compact(
            'totalLocations', 
            'totalReportsToday', 
            'unresolvedIncidents',
            'incidents'
        ));
    }

    public function resolveIncident($id)
    {
        try {
            // Removes the document completely to sync with Android view
            $this->firestore->collection('reports')->document($id)->delete();
            return back()->with('success', 'Incident marked as resolved and removed.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update: ' . $e->getMessage());
        }
    }
}