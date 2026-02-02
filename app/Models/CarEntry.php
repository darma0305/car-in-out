<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarEntry extends Model
{
    protected $fillable = [
        'license_plate',
        'driver_name',
        'status',
        'time_in',
        'time_out',
        'purpose',
        'notes'
    ];

    protected $casts = [
        'time_in' => 'datetime',
        'time_out' => 'datetime',
    ];

    // Scope untuk mobil yang masih di dalam
    public function scopeInside($query)
    {
        return $query->where('status', 'in');
    }

    // Scope untuk mobil yang sudah keluar
    public function scopeOutside($query)
    {
        return $query->where('status', 'out');
    }

    // Method untuk update status keluar
    public function markAsOut()
    {
        $this->update([
            'status' => 'out',
            'time_out' => now()
        ]);
    }
}