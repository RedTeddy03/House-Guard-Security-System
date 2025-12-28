<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $table = 'units';

    protected $fillable = [
        'unit_number',
        'current_resident_id',
        'ownership_status',
    ];

    public function currentResident()
    {
        return $this->belongsTo(Resident::class, 'current_resident_id', 'resident_id');
    }

    public function histories()
    {
        return $this->hasMany(ResidentHistory::class, 'unit_id');
    }
}
