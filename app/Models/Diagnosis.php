<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnosis extends Model
{
    // Laravel maneja el plural de "Diagnosis" como "Diagnoses" automáticamente para la tabla
    protected $table = 'diagnoses'; 

    protected $fillable = [
        'description', 'date', 'patient_id', 'doctor_id', 'severity', 'recommendations', 'diagnosis_type'
    ];

    public function patient() {
        return $this->belongsTo(Patient::class);
    }

    public function doctor() {
        return $this->belongsTo(Doctor::class);
    }

    public function treatments() {
        return $this->hasMany(Treatment::class);
    }
}