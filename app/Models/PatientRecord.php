<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'date',
        'disease_condition',
        'medications',
        'description',
        'attachments'
    ];

    protected $casts = [
        'date' => 'date',
        'attachments' => 'array'
    ];

   
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

   
    public function diseaseConditions()
    {
        return $this->hasMany(DiseaseCondition::class)->orderBy('date', 'desc');
    }
}