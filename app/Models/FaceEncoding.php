<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaceEncoding extends Model
{
    protected $fillable = [
        'student_id',
        'descriptor',
        'label',
    ];

    protected function casts(): array
    {
        return [
            'descriptor' => 'array', // 128-dimensional float array
        ];
    }

    // ─── Relationships ────────────────────────────────────

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
