<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PinSerial extends Model
{
    public $timestamps = true;

    protected $table = 'pin_serials';

    protected $guarded = ['id'];

    protected $fillable = [
        'serial'
    ];
}
