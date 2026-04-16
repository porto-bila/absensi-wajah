@extends('layouts.app')

@section('title', 'Edit Kelas - SmartFace Attendance')
@section('page-title', 'Edit Kelas')

@section('content')
<div class="max-w-lg">
    <div class="glass-card p-6 md:p-8 animate-fade-in-up">
        <h2 class="text-white font-semibold text-lg mb-6">Edit: {{ $classroom->name }}</h2>
        <form action="{{ route('classrooms.update', $classroom) }}" method="POST" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="form-label">Nama Kelas <span class="text-red-400">*</span></label>
                <input type="text" name="name" value="{{ old('name', $classroom->name) }}" class="form-input" required>
                @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Tingkat <span class="text-red-400">*</span></label>
                <select name="grade" class="form-input" required>
                    <option value="X" {{ old('grade', $classroom->grade) == 'X' ? 'selected' : '' }}>X (Sepuluh)</option>
                    <option value="XI" {{ old('grade', $classroom->grade) == 'XI' ? 'selected' : '' }}>XI (Sebelas)</option>
                    <option value="XII" {{ old('grade', $classroom->grade) == 'XII' ? 'selected' : '' }}>XII (Dua Belas)</option>
                </select>
            </div>
            <div>
                <label class="form-label">Tahun Ajaran <span class="text-red-400">*</span></label>
                <input type="text" name="academic_year" value="{{ old('academic_year', $classroom->academic_year) }}" class="form-input" required>
            </div>
            <div>
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $classroom->is_active) ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-gray-600 bg-gray-800 text-neon-pink focus:ring-neon-pink/30">
                    <span class="text-gray-300 text-sm">Kelas Aktif</span>
                </label>
            </div>
            <div class="flex items-center gap-3 pt-4">
                <button type="submit" class="btn-glow">Perbarui</button>
                <a href="{{ route('classrooms.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
