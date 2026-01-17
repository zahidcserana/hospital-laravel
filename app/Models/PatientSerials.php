<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientSerials extends Model
{
    public $timestamps = true;

    protected $table = 'patient_serials';

    protected $guarded = ['id'];

    protected $fillable = [
        'serial'
    ];
}
