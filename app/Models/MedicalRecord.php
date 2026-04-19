<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    protected $fillable = [
        'patient_id','doctor_id','appointment_id',
        'diagnosis','treatment','notes','attachment','follow_up_date'
    ];

    public function patient() { return $this->belongsTo(Patient::class); }
    public function doctor() { return $this->belongsTo(Doctor::class); }
    public function prescriptions() { return $this->hasMany(Prescription::class); }
}