<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IrSerial extends Model
{
    public $timestamps = true;

    protected $table = 'ir_serials';

    protected $guarded = ['id'];

    protected $fillable = [
        'serial'
    ];
}
