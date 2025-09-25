<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ULTG extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ultgs';

    protected $fillable = [
        'upt_id',
        'name',
        'description',
        'image',
        'status',
    ];

    public function upt()
    {
        return $this->belongsTo(UPT::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }
}
