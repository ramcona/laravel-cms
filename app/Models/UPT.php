<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UPT extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'upts';

    protected $fillable = [
        'name',
        'description',
        'image',
        'status',
    ];

    public function ultgs()
    {
        return $this->hasMany(ULTG::class);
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
