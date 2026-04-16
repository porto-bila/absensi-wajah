@extends('layouts.app')

@section('title', 'Riwayat Absensi - SmartFace Attendance')
@section('page-title', 'Riwayat Absensi')

@section('content')
<div class="space-y-6">
    {{-- Filters --}}
    <div class="glass-card p-4">
        <form method="GET" class="flex flex-col md:flex-row gap-3">
            <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
                <div>
                    <label class="form-label text-xs">Dari Tanggal</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input text-sm" id="filter-date-from">
                </div>
                <div>
                    <label class="form-label text-xs">Sampai Tanggal</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input text-sm" id="filter-date-to">
                </div>
                <div>
                    <label class="form-label text-xs">Kelas</label>
                    <select name="classroom_id" class="form-input text-sm" id="filter-class">
                        <option value="">Semua Kelas</option>
                        @foreach($classrooms as $cls)
                            <option value="{{ $cls->id }}" {{ request('classroom_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label text-xs">Status</label>
                    <select name="status" class="form-input text-sm" id="filter-status">
                        <option value="">Semua Status</option>
                        <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                        <option value="izin" {{ request('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="alpha" {{ request('status') == 'alpha' ? 'selected' : '' }}>Alpha</option>
                    </select>
                </div>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="btn-glow text-sm py-2.5 px-5">Filter</button>
                <a href="{{ route('attendance.history') }}" class="btn-secondary text-sm py-2.5 px-4">Reset</a>
            </div>
        </form>
    </div>

    {{-- Export Buttons --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('attendance.export.pdf', request()->query()) }}" class="btn-secondary inline-flex items-center gap-2 text-sm" id="btn-export-pdf">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Export PDF
        </a>
        <a href="{{ route('attendance.export.excel', request()->query()) }}" class="btn-secondary inline-flex items-center gap-2 text-sm" id="btn-export-excel">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Export Excel
        </a>
    </div>

    {{-- Table --}}
    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jam Masuk</th>
                        <th>Status</th>
                        <th>Confidence</th>
                        <th>WA</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $i => $att)
                    <tr>
                        <td class="text-gray-500">{{ $attendances->firstItem() + $i }}</td>
                        <td class="text-gray-300">{{ $att->date->format('d/m/Y') }}</td>
                        <td class="text-neon-pink font-mono">{{ $att->student->nis ?? '-' }}</td>
                        <td class="text-white font-medium">{{ $att->student->name ?? '-' }}</td>
                        <td><span class="badge badge-info">{{ $att->student->classroom->name ?? '-' }}</span></td>
                        <td class="text-gray-300">{{ $att->check_in_time ?? '-' }}</td>
                        <td><span class="badge {{ $att->status_badge }}">{{ ucfirst($att->status) }}</span></td>
                        <td class="text-gray-400">{{ $att->confidence ? round($att->confidence * 100, 1) . '%' : '-' }}</td>
                        <td>
                            @if($att->whatsapp_sent)
                                <span class="text-emerald-400" title="WA terkirim">✓</span>
                            @else
                                <span class="text-gray-600">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-12">
                            <svg class="w-16 h-16 mx-auto text-gray-700 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <p class="text-gray-500">Tidak ada data absensi</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($attendances->hasPages())
        <div class="pagination-wrapper p-4 border-t border-white/5">
            {{ $attendances->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
