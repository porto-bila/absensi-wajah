@extends('layouts.app')

@section('title', 'Pengaturan - SmartFace Attendance')
@section('page-title', 'Pengaturan Sistem')

@section('content')
<div class="max-w-3xl">
    <div class="glass-card p-6 md:p-8 animate-fade-in-up">
        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-white/5">
            <div class="w-10 h-10 rounded-lg bg-neon-purple/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-neon-purple" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-white font-semibold text-lg">Pengaturan Sistem</h2>
                <p class="text-gray-500 text-sm">Konfigurasi absensi dan integrasi WhatsApp</p>
            </div>
        </div>

        <form action="{{ route('settings.update') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Informasi Sekolah --}}
            <div>
                <h3 class="text-white font-medium mb-3 flex items-center gap-2">
                    🏫 Informasi Sekolah
                </h3>
                <div>
                    <label class="form-label">Nama Sekolah</label>
                    <input type="text" name="school_name" value="{{ $settings['school_name'] ?? 'SMK Negeri 1 SmartFace' }}" class="form-input" required>
                </div>
            </div>

            {{-- Waktu Absensi --}}
            <div class="pt-4 border-t border-white/5">
                <h3 class="text-white font-medium mb-3 flex items-center gap-2">
                    ⏰ Waktu Absensi
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="form-label">Jam Mulai Absen</label>
                        <input type="time" name="attendance_start_time" value="{{ $settings['attendance_start_time'] ?? '06:30' }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Batas Terlambat</label>
                        <input type="time" name="attendance_late_time" value="{{ $settings['attendance_late_time'] ?? '07:30' }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Jam Tutup Absen</label>
                        <input type="time" name="attendance_end_time" value="{{ $settings['attendance_end_time'] ?? '09:00' }}" class="form-input">
                    </div>
                </div>
            </div>

            {{-- WhatsApp --}}
            <div class="pt-4 border-t border-white/5">
                <h3 class="text-white font-medium mb-3 flex items-center gap-2">
                    📱 WhatsApp Integration (Fonnte)
                </h3>
                <div>
                    <label class="form-label">Fonnte API Token</label>
                    <input type="text" name="fonnte_token" value="{{ $settings['fonnte_token'] ?? '' }}" class="form-input" placeholder="Masukkan token dari fonnte.com">
                    <p class="text-gray-600 text-xs mt-1">Dapatkan token di <a href="https://fonnte.com" target="_blank" class="text-neon-pink hover:underline">fonnte.com</a></p>
                </div>
                <div class="mt-4">
                    <label class="form-label">Template Pesan WhatsApp</label>
                    <textarea name="whatsapp_message_template" rows="5" class="form-input" placeholder="Template pesan...">{{ $settings['whatsapp_message_template'] ?? "✅ *SmartFace Attendance*\n\nYth. Orang Tua/Wali dari *{nama}*,\n\nPutra/putri Anda telah hadir di sekolah.\n📅 Tanggal: {tanggal}\n🕐 Jam: {jam}\n📊 Status: {status}" }}</textarea>
                    <p class="text-gray-600 text-xs mt-1">Variabel: {nama}, {kelas}, {tanggal}, {jam}, {status}</p>
                </div>
            </div>

            {{-- Face Recognition --}}
            <div class="pt-4 border-t border-white/5">
                <h3 class="text-white font-medium mb-3 flex items-center gap-2">
                    🤖 Face Recognition
                </h3>
                <div>
                    <label class="form-label">Threshold Kemiripan (0.1 - 1.0)</label>
                    <input type="number" name="face_match_threshold" value="{{ $settings['face_match_threshold'] ?? '0.6' }}" class="form-input" step="0.05" min="0.1" max="1.0">
                    <p class="text-gray-600 text-xs mt-1">Semakin rendah = semakin ketat. Default: 0.6</p>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="btn-glow">💾 Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</div>
@endsection
