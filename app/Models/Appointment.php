<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'appointment_code','patient_id','doctor_id',
        'appointment_date','appointment_time','type','status','symptoms','notes'
    ];

    public function patient() { return $this->belongsTo(Patient::class); }
    public function doctor() { return $this->belongsTo(Doctor::class); }
    public function bill() { return $this->hasOne(Bill::class); }
    public function medicalRecord() { return $this->hasOne(MedicalRecord::class); }
}