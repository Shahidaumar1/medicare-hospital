<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user    = Auth::user();
        $patient = $user->patient;
        return view('patient.profile', compact('user', 'patient'));
    }

    public function update(Request $request)
    {
        $user    = Auth::user();
        $patient = $user->patient;

        $request->validate([
            'name'          => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'gender'        => 'required|in:male,female,other',
            'blood_group'   => 'required',
            'address'       => 'required|string',
            'city'          => 'required|string',
        ]);

        $user->update([
            'name'  => $request->name,
            'phone' => $request->phone,
        ]);

        $patient->update([
            'date_of_birth'            => $request->date_of_birth,
            'gender'                   => $request->gender,
            'blood_group'              => $request->blood_group,
            'address'                  => $request->address,
            'city'                     => $request->city,
            'emergency_contact'        => $request->emergency_contact,
            'emergency_contact_name'   => $request->emergency_contact_name,
            'allergies'                => $request->allergies,
        ]);

        return redirect()->route('patient.profile')
               ->with('success', 'Profile updated successfully!');
    }
}