<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PatientRecord;
use App\Models\DiseaseCondition;
use Illuminate\Support\Facades\Auth;

class PatientDashboardController extends Controller
{
    public function index(Request $request)
    {
        $patientRecord = PatientRecord::where('patient_id', Auth::id())->first();

        if (!$patientRecord) {
            return view('patient.dashboard', [
                'patientRecord' => null,
                'conditions' => collect([])
            ]);
        }

       
        $query = $patientRecord->diseaseConditions();

    
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('disease_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('medications', 'like', "%{$search}%");
            });
        }

     
        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }

     
        if ($request->filled('doctor')) {
            $query->whereHas('doctor', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->doctor}%");
            });
        }

   
        $sortOrder = $request->get('sort', 'desc');
        $query->orderBy('date', $sortOrder);

        $conditions = $query->with('doctor')->get();

        return view('patient.dashboard', compact('patientRecord', 'conditions'));
    }
}