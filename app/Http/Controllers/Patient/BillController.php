<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use Illuminate\Support\Facades\Auth;

class BillController extends Controller
{
    public function index()
    {
        $patient = Auth::user()->patient;
        $bills   = Bill::where('patient_id', $patient->id)
                   ->with('appointment.doctor.user')
                   ->latest()->paginate(10);
        $totalPending = Bill::where('patient_id', $patient->id)
                        ->where('status', 'pending')->sum('total_amount');
        return view('patient.bills', compact('bills', 'totalPending'));
    }
}