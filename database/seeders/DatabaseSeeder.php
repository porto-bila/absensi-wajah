<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Admin User ─────────────────────────────────────
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@smartface.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // ─── Guru Users ─────────────────────────────────────
        $guruNames = ['Budi Santoso', 'Siti Rahayu', 'Ahmad Wijaya'];
        foreach ($guruNames as $i => $name) {
            User::create([
                'name' => $name,
                'email' => 'guru' . ($i + 1) . '@smartface.com',
                'password' => Hash::make('password'),
                'role' => 'guru',
            ]);
        }

        User::create([
            'name' => 'Guru Demo',
            'email' => 'guru@smartface.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        // ─── Classrooms ─────────────────────────────────────
        $classes = [
            ['name' => 'X-A', 'grade' => 'X', 'academic_year' => '2025/2026'],
            ['name' => 'X-B', 'grade' => 'X', 'academic_year' => '2025/2026'],
            ['name' => 'XI-A', 'grade' => 'XI', 'academic_year' => '2025/2026'],
            ['name' => 'XI-B', 'grade' => 'XI', 'academic_year' => '2025/2026'],
            ['name' => 'XII-A', 'grade' => 'XII', 'academic_year' => '2025/2026'],
            ['name' => 'XII-B', 'grade' => 'XII', 'academic_year' => '2025/2026'],
        ];

        foreach ($classes as $classData) {
            Classroom::create($classData);
        }

        // ─── Default Settings ────────────────────────────────
        $settings = [
            ['key' => 'school_name', 'value' => 'SMK Negeri 1 SmartFace', 'description' => 'Nama sekolah'],
            ['key' => 'attendance_start_time', 'value' => '06:30', 'description' => 'Jam mulai absen'],
            ['key' => 'attendance_late_time', 'value' => '07:30', 'description' => 'Batas waktu terlambat'],
            ['key' => 'attendance_end_time', 'value' => '09:00', 'description' => 'Jam tutup absen'],
            ['key' => 'fonnte_token', 'value' => '', 'description' => 'Token API Fonnte'],
            ['key' => 'whatsapp_message_template', 'value' => "✅ *SmartFace Attendance*\n\nYth. Orang Tua/Wali dari *{nama}*,\nPutra/putri Anda telah hadir.\n📅 {tanggal} | 🕐 {jam}\n📊 Status: {status}", 'description' => 'Template pesan WhatsApp'],
            ['key' => 'face_match_threshold', 'value' => '0.6', 'description' => 'Threshold face matching (0.1-1.0)'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
