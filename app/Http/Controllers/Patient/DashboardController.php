<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Bill;
use App\Models\Doctor;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $patient = Auth::user()->patient;
        $totalAppointments = Appointment::where('patient_id', $patient->id)->count();
        $pendingAppointments = Appointment::where('patient_id', $patient->id)
                                ->where('status', 'pending')->count();
        $completedAppointments = Appointment::where('patient_id', $patient->id)
                                ->where('status', 'completed')->count();
        $pendingBills = Bill::where('patient_id', $patient->id)
                        ->where('status', 'pending')->sum('total_amount');
        $recentAppointments = Appointment::where('patient_id', $patient->id)
                                ->with('doctor.user')
                                ->latest()->take(5)->get();

        return view('patient.dashboard', compact(
            'patient', 'totalAppointments', 'pendingAppointments',
            'completedAppointments', 'pendingBills', 'recentAppointments'
        ));
    }
}