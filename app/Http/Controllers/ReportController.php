<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Factory;

class ReportController extends Controller
{
    private $database;

    public function __construct()
    {
        // Change BASE_CREDENTIALS to FIREBASE_CREDENTIALS to match your .env
        $factory = (new Factory)
            ->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')))
            ->withDatabaseUri(env('FIREBASE_DATABASE_URL'));

        $this->database = $factory->createDatabase();
    }

    /**
     * Display a listing of crowdsourced reports.
     */
    public function index()
    {
        // Fetch all data from the "Incidents" node in Firebase
        $firebaseIncidents = $this->database->getReference('Incidents')->getValue();
        
        return view('admin.reports.index', compact('firebaseIncidents'));
    }

    /**
     * Display the specified report details.
     */
    public function show($id)
    {
        // Fetch the specific incident by its unique Firebase ID
        $report = $this->database->getReference('Incidents/' . $id)->getValue();
        
        if (!$report) {
            return redirect()->route('admin.reports.index')->with('error', 'Report not found.');
        }

        return view('admin.reports.show', compact('report', 'id'));
    }

    /**
     * Remove the specified report from Firebase.
     */
    public function destroy($id)
    {
        // Delete the node from the Realtime Database
        $this->database->getReference('Incidents/' . $id)->remove();

        return redirect()->route('admin.reports.index')->with('success', 'Incident report successfully removed.');
    }
}