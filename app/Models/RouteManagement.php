<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RouteManagement extends Model
{
    use HasFactory;

    protected $table = 'route_managements';

    protected $fillable = [
        'route_name',
        'route_path',
        'method',
        'controller',
        'action',
        'middleware',
        'description',
        'is_active',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }
}
