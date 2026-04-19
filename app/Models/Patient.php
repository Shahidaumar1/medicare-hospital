<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'user_id', 'patient_code', 'date_of_birth',
        'gender', 'blood_group', 'address', 'city',
        'emergency_contact', 'emergency_contact_name', 'allergies'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}