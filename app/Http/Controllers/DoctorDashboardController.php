<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DoctorDashboardController extends Controller
{

    public function index()
    {
        $doctor = Auth::user();
        $totalPatients = $doctor->createdPatientRecords()->distinct('patient_id')->count();
        $totalRecords = $doctor->createdPatientRecords()->count();
        $totalConditions = $doctor->createdDiseaseConditions()->count();

        return view('doctor.dashboard', compact('totalPatients', 'totalRecords', 'totalConditions'));
    }
}