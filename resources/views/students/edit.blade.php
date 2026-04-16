@extends('layouts.app')

@section('title', 'Edit Siswa - SmartFace Attendance')
@section('page-title', 'Edit Siswa')

@section('content')
<div class="max-w-2xl">
    <div class="glass-card p-6 md:p-8 animate-fade-in-up">
        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-white/5">
            <div class="w-10 h-10 rounded-lg bg-amber-500/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-white font-semibold text-lg">Edit: {{ $student->name }}</h2>
                <p class="text-gray-500 text-sm">Perbarui informasi siswa</p>
            </div>
        </div>

        <form action="{{ route('students.update', $student) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="form-label">NIS <span class="text-red-400">*</span></label>
                    <input type="text" name="nis" value="{{ old('nis', $student->nis) }}" class="form-input" required>
                    @error('nis') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Nama Lengkap <span class="text-red-400">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $student->name) }}" class="form-input" required>
                    @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="form-label">Kelas <span class="text-red-400">*</span></label>
                    <select name="classroom_id" class="form-input" required>
                        @foreach($classrooms as $cls)
                            <option value="{{ $cls->id }}" {{ old('classroom_id', $student->classroom_id) == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                        @endforeach
                    </select>
                    @error('classroom_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">No WhatsApp Orang Tua</label>
                    <input type="text" name="parent_phone" value="{{ old('parent_phone', $student->parent_phone) }}" class="form-input" placeholder="08xxxxxxxxxx">
                    @error('parent_phone') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="form-label">Foto Siswa</label>
                @if($student->photo_path)
                    <p class="text-gray-500 text-xs mb-2">Foto saat ini tersimpan. Upload baru untuk mengganti.</p>
                @endif
                <input type="file" name="photo" accept="image/*" class="form-input">
                @error('photo') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3 pt-4">
                <button type="submit" class="btn-glow">Perbarui</button>
                <a href="{{ route('students.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
