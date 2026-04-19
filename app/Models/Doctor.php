<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'user_id','doctor_code','specialization','qualification',
        'experience_years','consultation_fee','hospital_branch',
        'available_days','available_from','available_to','bio','is_available'
    ];
    protected $casts = ['available_days' => 'array'];

    public function user() { return $this->belongsTo(User::class); }
    public function appointments() { return $this->hasMany(Appointment::class); }
}