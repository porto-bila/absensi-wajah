@extends('layouts.app')

@section('title', 'Registrasi Wajah - SmartFace Attendance')
@section('page-title', 'Registrasi Wajah')

@section('content')
<div class="space-y-6">
    <p class="text-gray-400 text-sm">Daftarkan wajah siswa untuk absensi otomatis</p>

    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jumlah Data Wajah</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $i => $student)
                    <tr>
                        <td class="text-gray-500">{{ $i + 1 }}</td>
                        <td class="text-neon-pink font-mono">{{ $student->nis }}</td>
                        <td class="text-white font-medium">{{ $student->name }}</td>
                        <td><span class="badge badge-info">{{ $student->classroom->name ?? '-' }}</span></td>
                        <td>
                            <span class="text-gray-300">{{ $student->encoding_count }} data</span>
                        </td>
                        <td>
                            @if($student->face_registered)
                                <span class="badge badge-success">✓ Terdaftar</span>
                            @else
                                <span class="badge badge-danger">✗ Belum</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('face.register', $student) }}" class="btn-glow text-sm py-2 px-4 inline-flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $student->face_registered ? 'Update Wajah' : 'Daftarkan' }}
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
