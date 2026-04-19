<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    public function index()
    {
        $patient = Auth::user()->patient;
        $appointments = Appointment::where('patient_id', $patient->id)
                        ->with('doctor.user')
                        ->latest()->paginate(10);
        return view('patient.appointments', compact('appointments'));
    }

    public function create()
    {
        $doctors = Doctor::with('user')->where('is_available', true)->get();
        return view('patient.book-appointment', compact('doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id'          => 'required|exists:doctors,id',
            'appointment_date'   => 'required|date|after:today',
            'appointment_time'   => 'required',
            'symptoms'           => 'required|string|max:500',
            'type'               => 'required|in:online,physical',
        ]);

        $patient = Auth::user()->patient;

        Appointment::create([
            'appointment_code'  => 'APT-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT),
            'patient_id'        => $patient->id,
            'doctor_id'         => $request->doctor_id,
            'appointment_date'  => $request->appointment_date,
            'appointment_time'  => $request->appointment_time,
            'type'              => $request->type,
            'symptoms'          => $request->symptoms,
            'status'            => 'pending',
        ]);

        return redirect()->route('patient.appointments')
               ->with('success', 'Appointment booked successfully!');
    }

    public function destroy($id)
    {
        $patient = Auth::user()->patient;
        $appointment = Appointment::where('id', $id)
                        ->where('patient_id', $patient->id)->firstOrFail();
        $appointment->update(['status' => 'cancelled']);

        return redirect()->route('patient.appointments')
               ->with('success', 'Appointment cancelled.');
    }
}