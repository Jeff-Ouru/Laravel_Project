<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\User;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:prescriptions.view')->only(['index', 'show']);
        $this->middleware('permission:prescriptions.manage')->except(['index', 'show']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prescriptions = Prescription::latest()->paginate(10);
        
        // Calculate prescription metrics
        $totalPrescriptions = Prescription::count();
        $activePrescriptions = Prescription::where('status', 'active')->count();
        $issuedPrescriptions = Prescription::where('status', 'issued')->count();
        $pendingPrescriptions = Prescription::where('status', 'pending')->count();
        $completedPrescriptions = Prescription::where('status', 'completed')->count();
        $totalQuantity = Prescription::sum('quantity');
        
        // Get active/issued prescriptions grouped by drug
        $activeByDrug = Prescription::whereIn('status', ['active', 'issued'])
            ->select('drug_name')
            ->selectRaw('COUNT(*) as count')
            ->selectRaw('SUM(quantity) as total_quantity')
            ->groupBy('drug_name')
            ->orderByRaw('COUNT(*) DESC')
            ->take(10)
            ->get();
        
        // Get recent active prescriptions
        $recentActive = Prescription::whereIn('status', ['active', 'issued'])
            ->latest()
            ->take(5)
            ->get();
        
        return view('prescriptions.index', compact(
            'prescriptions',
            'totalPrescriptions',
            'activePrescriptions',
            'issuedPrescriptions',
            'pendingPrescriptions',
            'completedPrescriptions',
            'totalQuantity',
            'activeByDrug',
            'recentActive'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $patient = null;
        if ($request->filled('patient_id')) {
            $patient = User::find($request->input('patient_id'));
        }

        return view('prescriptions.create', compact('patient'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'nullable|exists:users,id',
            'patient_name' => 'required|string|max:255',
            'drug_name' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'prescribed_at' => 'required|date',
            'status' => 'required|string|max:50',
            'notes' => 'nullable|string',
        ]);

        if (!empty($data['patient_id'])) {
            $patient = User::find($data['patient_id']);
            if ($patient) {
                $data['patient_name'] = $patient->name;
            }
        }

        Prescription::create($data);

        return redirect()->route('prescriptions.index')->with('success', 'Prescription created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Prescription $prescription)
    {
        return view('prescriptions.show', compact('prescription'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prescription $prescription)
    {
        return view('prescriptions.edit', compact('prescription'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prescription $prescription)
    {
        $data = $request->validate([
            'patient_id' => 'nullable|exists:users,id',
            'patient_name' => 'required|string|max:255',
            'drug_name' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'prescribed_at' => 'required|date',
            'status' => 'required|string|max:50',
            'notes' => 'nullable|string',
        ]);

        if (!empty($data['patient_id'])) {
            $patient = User::find($data['patient_id']);
            if ($patient) {
                $data['patient_name'] = $patient->name;
            }
        }

        $prescription->update($data);

        return redirect()->route('prescriptions.index')->with('success', 'Prescription updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prescription $prescription)
    {
        $prescription->delete();
        return redirect()->route('prescriptions.index')->with('success', 'Prescription deleted successfully.');
    }
}
