<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GinSerial extends Model
{
    public $timestamps = true;

    protected $table = 'gin_serials';

    protected $guarded = ['id'];

    protected $fillable = [
        'serial'
    ];
}
