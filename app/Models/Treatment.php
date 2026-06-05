<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Treatment extends Model
{
    protected $fillable = [
        'name',
        'description',
        'duration',
        'diagnosis_id',
        'doctor_id',
        'status',
        'administration_frequency'
    ];

    public function diagnosis()
    {
        return $this->belongsTo(Diagnosis::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}