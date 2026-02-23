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
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    
    public function createdPatientRecords()
    {
        return $this->hasMany(PatientRecord::class, 'doctor_id');
    }


    public function patientRecords()
    {
        return $this->hasMany(PatientRecord::class, 'patient_id');
    }

  
    public function createdDiseaseConditions()
    {
        return $this->hasMany(DiseaseCondition::class, 'doctor_id');
    }

   
    public function isDoctor()
    {
        return $this->role === 'doctor';
    }

    public function isPatient()
    {
        return $this->role === 'patient';
    }
}