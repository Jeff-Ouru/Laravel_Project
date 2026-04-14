<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:patients.view')->only(['index', 'show']);
        $this->middleware('permission:patients.manage')->except(['index', 'show']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::latest()->paginate(10);

        // Calculate patient metrics
        $totalPatients = Patient::count();
        $activePatients = Patient::active()->count();
        $inactivePatients = Patient::where('status', 'inactive')->count();
        $patientsWithActivePrescriptions = Patient::whereHas('prescriptions', function($query) {
            $query->whereIn('status', ['active', 'issued']);
        })->count();

        return view('patients.index', compact(
            'patients',
            'totalPatients',
            'activePatients',
            'inactivePatients',
            'patientsWithActivePrescriptions'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:patients,email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'medical_history' => 'nullable|string',
            'allergies' => 'nullable|string',
            'current_medications' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        Patient::create($request->all());

        return redirect()->route('patients.index')->with('success', 'Patient was added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        // Load prescriptions with statistics
        $patient->load(['prescriptions' => function($query) {
            $query->latest();
        }]);

        // Calculate prescription statistics
        $totalPrescriptions = $patient->prescriptions->count();
        $activePrescriptions = $patient->prescriptions->whereIn('status', ['active', 'issued'])->count();
        $completedPrescriptions = $patient->prescriptions->where('status', 'completed')->count();
        $pendingPrescriptions = $patient->prescriptions->where('status', 'pending')->count();
        $recentPrescriptions = $patient->prescriptions->take(8);

        // Group prescriptions by drug
        $medicationsByDrug = $patient->prescriptions
            ->groupBy('drug_name')
            ->map(fn($items) => [
                'count' => $items->count(),
                'total_quantity' => $items->sum('quantity'),
                'latest_prescribed' => $items->first()->prescribed_at,
                'status' => $items->first()->status,
            ])
            ->toArray();

        return view('patients.show', compact(
            'patient',
            'totalPrescriptions',
            'activePrescriptions',
            'completedPrescriptions',
            'pendingPrescriptions',
            'recentPrescriptions',
            'medicationsByDrug'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Patient $patient)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:patients,email,' . $patient->id,
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'medical_history' => 'nullable|string',
            'allergies' => 'nullable|string',
            'current_medications' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $patient->update($data);

        return redirect()->route('patients.index')->with('success', 'Patient updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()->route('patients.index')->with('success', 'Patient deleted successfully.');
    }
}
