<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'classroom_id',
        'nis',
        'name',
        'parent_phone',
        'photo_path',
        'is_active',
        'face_registered',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'face_registered' => 'boolean',
        ];
    }

    // ─── Relationships ────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function faceEncodings()
    {
        return $this->hasMany(FaceEncoding::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // ─── Scopes ───────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFaceRegistered($query)
    {
        return $query->where('face_registered', true);
    }

    // ─── Helpers ──────────────────────────────────────────

    public function todayAttendance()
    {
        return $this->attendances()->whereDate('date', today())->first();
    }

    public function hasAttendedToday(): bool
    {
        return $this->attendances()->whereDate('date', today())->exists();
    }
}
