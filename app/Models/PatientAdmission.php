<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientAdmission extends Model
{
    protected $guarded = [];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patients::class);
    }

    public function createdBy(){
        return $this->hasOne(User::class,'id','created_by');
    }
}
