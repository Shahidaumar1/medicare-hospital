<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $fillable = [
        'medical_record_id','medicine_id','dosage','duration_days','instructions'
    ];

    public function medicine() { return $this->belongsTo(Medicine::class); }
}