<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappLog extends Model
{
    protected $fillable = [
        'attendance_id',
        'phone',
        'message',
        'status',
        'response',
    ];

    // ─── Relationships ────────────────────────────────────

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }
}
