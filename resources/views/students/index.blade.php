@extends('layouts.app')

@section('title', 'Data Siswa - SmartFace Attendance')
@section('page-title', 'Data Siswa')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <p class="text-gray-400 text-sm">Kelola data siswa dan informasi orang tua</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn-glow inline-flex items-center gap-2" id="btn-add-student">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Tambah Siswa
        </a>
    </div>

    {{-- Filters --}}
    <div class="glass-card p-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIS..." class="form-input" id="search-student">
            </div>
            <select name="classroom_id" class="form-input sm:w-48" id="filter-classroom">
                <option value="">Semua Kelas</option>
                @foreach($classrooms as $cls)
                    <option value="{{ $cls->id }}" {{ request('classroom_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-secondary">Filter</button>
        </form>
    </div>

    {{-- Table --}}
    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>No WA Orang Tua</th>
                        <th>Wajah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $i => $student)
                    <tr class="animate-fade-in-up" style="animation-delay: {{ $i * 0.03 }}s">
                        <td class="text-gray-500">{{ $students->firstItem() + $i }}</td>
                        <td>
                            <span class="text-neon-pink font-mono">{{ $student->nis }}</span>
                        </td>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-neon-pink/20 to-fuchsia/20 flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr($student->name, 0, 2)) }}
                                </div>
                                <span class="text-white font-medium">{{ $student->name }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge badge-info">{{ $student->classroom->name ?? '-' }}</span>
                        </td>
                        <td class="text-gray-300">{{ $student->parent_phone ?? '-' }}</td>
                        <td>
                            @if($student->face_registered)
                                <span class="badge badge-success">✓ Terdaftar</span>
                            @else
                                <span class="badge badge-danger">✗ Belum</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('face.register', $student) }}" class="text-neon-pink hover:text-neon-pink/80 transition" title="Registrasi Wajah">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </a>
                                <a href="{{ route('students.edit', $student) }}" class="text-amber-400 hover:text-amber-300 transition" title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Yakin hapus siswa ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition" title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12">
                            <svg class="w-16 h-16 mx-auto text-gray-700 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/>
                            </svg>
                            <p class="text-gray-500">Belum ada data siswa</p>
                            <a href="{{ route('students.create') }}" class="text-neon-pink text-sm hover:underline mt-1 inline-block">+ Tambah siswa pertama</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($students->hasPages())
        <div class="pagination-wrapper p-4 border-t border-white/5">
            {{ $students->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
