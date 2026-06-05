<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'first_name', 'last_name', 'specialty', 'phone', 'email', 'license', 'years_of_experience'
    ];

    public function appointments() {
        return $this->hasMany(Appointment::class);
    }

    public function diagnoses() {
        return $this->hasMany(Diagnosis::class);
    }

    public function treatments() {
        return $this->hasMany(Treatment::class);
    }
}
