<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bidang extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'ultg_id',
    ];

    public function ultg()
    {
        return $this->belongsTo(ULTG::class);
    }
}