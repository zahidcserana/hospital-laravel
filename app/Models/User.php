<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getRole(){
        return $this->hasOne(Role::class,'role_id','role_id');
    }

    public function getBranch(){
        return $this->hasOne(Branch::class,'id','branch_id');
    }

    public function getDepartment(){
        return $this->hasOne(Department::class,'id','department_id');
    }

    public function getDesignation(){
        return $this->hasOne(Designation::class,'id','designation_id');
    }

    public function getDivision(){
        return $this->hasOne(Division::class,'division_id','division_id');
    }

    public function getDistrict(){
        return $this->hasOne(District::class,'district_id','district_id');
    }

    public function getUpazila(){
        return $this->hasOne(Upazila::class,'upazila_id','upazila_id');
    }
}
