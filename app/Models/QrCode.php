<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QrCode extends Model
{
    use HasFactory;

    protected $primaryKey = 'qrcode_id';

    protected $table = 'qrcodes';

    protected $fillable = [
        'visitor_id',
        'content',
        'qr_image_url',
        'issued_at',
        'expires_at',
        'is_active',
    ];

    public function visitor()
    {
        return $this->belongsTo(Visitor::class, 'visitor_id', 'visitor_id');
    }

    /**
     * Check if the QR code has expired
     */
    public function isExpired(): bool
    {
        if (!$this->expires_at) {
            return false;
        }
        
        return \Carbon\Carbon::now()->greaterThan(\Carbon\Carbon::parse($this->expires_at));
    }

    /**
     * Get the effective active status (considering expiry)
     */
    public function getEffectiveActiveStatus(): bool
    {
        return $this->is_active && !$this->isExpired();
    }
}


