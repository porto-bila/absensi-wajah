@extends('layouts.app')

@section('title', 'Tambah Kelas - SmartFace Attendance')
@section('page-title', 'Tambah Kelas')

@section('content')
<div class="max-w-lg">
    <div class="glass-card p-6 md:p-8 animate-fade-in-up">
        <h2 class="text-white font-semibold text-lg mb-6">Data Kelas Baru</h2>
        <form action="{{ route('classrooms.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="form-label">Nama Kelas <span class="text-red-400">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-input" placeholder="Contoh: X-A, XI-IPA-1" required>
                @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Tingkat <span class="text-red-400">*</span></label>
                <select name="grade" class="form-input" required>
                    <option value="">Pilih Tingkat</option>
                    <option value="X" {{ old('grade') == 'X' ? 'selected' : '' }}>X (Sepuluh)</option>
                    <option value="XI" {{ old('grade') == 'XI' ? 'selected' : '' }}>XI (Sebelas)</option>
                    <option value="XII" {{ old('grade') == 'XII' ? 'selected' : '' }}>XII (Dua Belas)</option>
                </select>
                @error('grade') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Tahun Ajaran <span class="text-red-400">*</span></label>
                <input type="text" name="academic_year" value="{{ old('academic_year', date('Y') . '/' . (date('Y')+1)) }}" class="form-input" placeholder="2025/2026" required>
                @error('academic_year') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-center gap-3 pt-4">
                <button type="submit" class="btn-glow">Simpan</button>
                <a href="{{ route('classrooms.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
