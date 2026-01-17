<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillingSerial extends Model
{
    public $timestamps = true;

    protected $table = 'billing_serials';

    protected $guarded = ['id'];

    protected $fillable = [
        'serial'
    ];
}
