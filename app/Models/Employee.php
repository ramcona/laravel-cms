<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\HasApiTokens;

class Employee extends Model
{
    use SoftDeletes, HasApiTokens;

    protected $fillable = [
        'name',
        'employee_id',
        'phone_number',
        'bidang_id',
        'type',
        'password',
        'image_profile',
        'ultg_id',
        'fcm_token',
    ];

    protected $hidden = [
        'password',
    ];

    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    public function ultg()
    {
        return $this->belongsTo(ULTG::class);
    }

    // Mutator to hash the password before saving
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }
}