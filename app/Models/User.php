<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'profile_photo',
        'is_active'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function patient() {
        return $this->hasOne(Patient::class);
    }

    public function doctor() {
        return $this->hasOne(Doctor::class);
    }

    // Role helpers
    public function isAdmin() {
        return $this->role === 'admin';
    }

    public function isDoctor() {
        return $this->role === 'doctor';
    }

    public function isPatient() {
        return $this->role === 'patient';
    }
}