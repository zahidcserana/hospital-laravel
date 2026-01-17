<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IpdServiceSerial extends Model
{
    public $timestamps = true;

    protected $guarded = ['id'];

    protected $fillable = [
        'serial'
    ];
}
