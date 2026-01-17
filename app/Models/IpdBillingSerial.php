<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IpdBillingSerial extends Model
{
    public $timestamps = true;

    protected $guarded = ['id'];

    protected $fillable = [
        'serial'
    ];
}
