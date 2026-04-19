<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LabOrder extends Model
{
    protected $fillable = [
        'order_code','patient_id','lab_test_id','doctor_id',
        'status','result','report_file','result_date'
    ];

    public function patient() { return $this->belongsTo(Patient::class); }
    public function labTest() { return $this->belongsTo(LabTest::class); }
    public function doctor() { return $this->belongsTo(Doctor::class); }
}