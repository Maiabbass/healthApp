<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiseaseCondition extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_record_id',
        'doctor_id',
        'disease_name',
        'description',
        'medications',
        'attachments',
        'date'
    ];

    protected $casts = [
        'date' => 'date',
        'attachments' => 'array'
    ];

    
    public function patientRecord()
    {
        return $this->belongsTo(PatientRecord::class);
    }


    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}