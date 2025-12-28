<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    use HasFactory;

    protected $primaryKey = 'visitor_id';

    protected $fillable = [
        'resident_id',
        'name',
        'visitor_type',
        'visitor_code',
        'ic_passport',
        'vehicle_no', // use vehicle_no instead of vehicle_plate
        'phone',
        'vehicle_type',
        'purpose',
    ];

    public function qrcode()
    {
        return $this->hasOne(QrCode::class, 'visitor_id', 'visitor_id');
    }
}
