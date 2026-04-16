<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'date',
        'check_in_time',
        'status',
        'confidence',
        'whatsapp_sent',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'confidence' => 'float',
            'whatsapp_sent' => 'boolean',
        ];
    }

    // ─── Relationships ────────────────────────────────────

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function whatsappLog()
    {
        return $this->hasOne(WhatsappLog::class);
    }

    // ─── Scopes ───────────────────────────────────────────

    public function scopeToday($query)
    {
        return $query->whereDate('date', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('date', now()->month)
                     ->whereYear('date', now()->year);
    }

    public function scopeByDateRange($query, $from, $to)
    {
        return $query->whereBetween('date', [$from, $to]);
    }

    // ─── Helpers ──────────────────────────────────────────

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'hadir' => 'bg-emerald-500/20 text-emerald-400',
            'terlambat' => 'bg-amber-500/20 text-amber-400',
            'izin' => 'bg-blue-500/20 text-blue-400',
            'sakit' => 'bg-purple-500/20 text-purple-400',
            'alpha' => 'bg-red-500/20 text-red-400',
            default => 'bg-gray-500/20 text-gray-400',
        };
    }
}
