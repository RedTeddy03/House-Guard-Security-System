<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resident extends Model
{
    use HasFactory;

    protected $table = 'residents';
    protected $primaryKey = 'resident_id';

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'unit_no',
        'vehicle_type',
        'vehicle_no_plate',
        'resident_type',
    ];

    public function owner()
    {
        return $this->hasOne(Owner::class, 'resident_id', 'resident_id');
    }

    public function histories()
    {
        return $this->hasMany(ResidentHistory::class, 'resident_id', 'resident_id');
    }
}
