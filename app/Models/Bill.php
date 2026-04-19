<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = [
        'bill_code','patient_id','appointment_id','consultation_fee',
        'medicine_charges','lab_charges','other_charges',
        'discount','total_amount','status','payment_method','paid_at'
    ];

    public function patient() { return $this->belongsTo(Patient::class); }
    public function appointment() { return $this->belongsTo(Appointment::class); }
}