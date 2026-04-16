@extends('layouts.app')

@section('title', 'Tambah Siswa - SmartFace Attendance')
@section('page-title', 'Tambah Siswa')

@section('content')
<div class="max-w-2xl">
    <div class="glass-card p-6 md:p-8 animate-fade-in-up">
        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-white/5">
            <div class="w-10 h-10 rounded-lg bg-neon-pink/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-neon-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-white font-semibold text-lg">Data Siswa Baru</h2>
                <p class="text-gray-500 text-sm">Isi informasi siswa di bawah ini</p>
            </div>
        </div>

        <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="form-label">NIS <span class="text-red-400">*</span></label>
                    <input type="text" name="nis" value="{{ old('nis') }}" class="form-input" placeholder="Nomor Induk Siswa" required id="input-nis">
                    @error('nis') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Nama Lengkap <span class="text-red-400">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-input" placeholder="Nama lengkap siswa" required id="input-name">
                    @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="form-label">Kelas <span class="text-red-400">*</span></label>
                    <select name="classroom_id" class="form-input" required id="input-classroom">
                        <option value="">Pilih Kelas</option>
                        @foreach($classrooms as $cls)
                            <option value="{{ $cls->id }}" {{ old('classroom_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                        @endforeach
                    </select>
                    @error('classroom_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">No WhatsApp Orang Tua</label>
                    <input type="text" name="parent_phone" value="{{ old('parent_phone') }}" class="form-input" placeholder="08xxxxxxxxxx" id="input-phone">
                    @error('parent_phone') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="form-label">Foto Siswa (opsional)</label>
                <input type="file" name="photo" accept="image/*" class="form-input" id="input-photo">
                @error('photo') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3 pt-4">
                <button type="submit" class="btn-glow" id="btn-save-student">Simpan</button>
                <a href="{{ route('students.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
