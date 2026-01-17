<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorSerial extends Model
{
    public $timestamps = true;

    protected $table = 'doctor_serials';

    protected $guarded = ['id'];

    protected $fillable = [
        'serial'
    ];
}
