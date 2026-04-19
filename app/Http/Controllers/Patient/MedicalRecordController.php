<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use Illuminate\Support\Facades\Auth;

class MedicalRecordController extends Controller
{
    public function index()
    {
        $patient = Auth::user()->patient;
        $records = MedicalRecord::where('patient_id', $patient->id)
                   ->with('doctor.user')
                   ->latest()->paginate(10);
        return view('patient.medical-records', compact('records'));
    }
}