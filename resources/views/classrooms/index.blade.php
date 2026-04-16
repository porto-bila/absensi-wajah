@extends('layouts.app')

@section('title', 'Data Kelas - SmartFace Attendance')
@section('page-title', 'Data Kelas')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <p class="text-gray-400 text-sm">Kelola data kelas dan tahun ajaran</p>
        <a href="{{ route('classrooms.create') }}" class="btn-glow inline-flex items-center gap-2" id="btn-add-classroom">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Tambah Kelas
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($classrooms as $i => $classroom)
        <div class="glass-card p-5 animate-fade-in-up" style="animation-delay: {{ $i * 0.05 }}s">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-neon-pink/20 to-fuchsia/20 flex items-center justify-center">
                    <span class="text-white font-bold text-sm">{{ $classroom->grade }}</span>
                </div>
                <div class="flex items-center gap-1">
                    <a href="{{ route('classrooms.edit', $classroom) }}" class="p-2 rounded-lg hover:bg-white/5 text-gray-400 hover:text-amber-400 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </a>
                    <form action="{{ route('classrooms.destroy', $classroom) }}" method="POST" onsubmit="return confirm('Yakin hapus kelas ini?')">
                        @csrf @method('DELETE')
                        <button class="p-2 rounded-lg hover:bg-white/5 text-gray-400 hover:text-red-400 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            <h3 class="text-white font-semibold text-lg">{{ $classroom->name }}</h3>
            <p class="text-gray-500 text-sm mt-1">Tahun Ajaran: {{ $classroom->academic_year }}</p>
            <div class="mt-4 pt-3 border-t border-white/5 flex items-center justify-between">
                <div class="flex items-center gap-2 text-gray-400 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/>
                    </svg>
                    {{ $classroom->students_count }} siswa
                </div>
                @if($classroom->is_active)
                    <span class="badge badge-success">Aktif</span>
                @else
                    <span class="badge badge-danger">Nonaktif</span>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-16">
            <svg class="w-16 h-16 mx-auto text-gray-700 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
            </svg>
            <p class="text-gray-500">Belum ada data kelas</p>
        </div>
        @endforelse
    </div>

    @if($classrooms->hasPages())
    <div class="pagination-wrapper">
        {{ $classrooms->links() }}
    </div>
    @endif
</div>
@endsection
