@extends('layouts.app')

@section('title', 'Dashboard - SmartFace Attendance')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    {{-- Stat Cards Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        {{-- Total Siswa --}}
        <div class="stat-card pink animate-fade-in-up" style="animation-delay: 0.05s">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-lg bg-neon-pink/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-neon-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white">{{ $totalStudents }}</p>
            <p class="text-gray-400 text-xs mt-1">Total Siswa</p>
        </div>

        {{-- Hadir Hari Ini --}}
        <div class="stat-card green animate-fade-in-up" style="animation-delay: 0.1s">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white">{{ $todayPresent }}</p>
            <p class="text-gray-400 text-xs mt-1">Hadir Hari Ini</p>
        </div>

        {{-- Terlambat --}}
        <div class="stat-card amber animate-fade-in-up" style="animation-delay: 0.15s">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-lg bg-amber-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white">{{ $todayLate }}</p>
            <p class="text-gray-400 text-xs mt-1">Terlambat</p>
        </div>

        {{-- Belum Absen --}}
        <div class="stat-card red animate-fade-in-up" style="animation-delay: 0.2s">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-lg bg-red-500/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white">{{ $todayAbsent }}</p>
            <p class="text-gray-400 text-xs mt-1">Belum Absen</p>
        </div>

        {{-- Total Kelas --}}
        <div class="stat-card fuchsia animate-fade-in-up" style="animation-delay: 0.25s">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-lg bg-fuchsia/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-fuchsia" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white">{{ $totalClassrooms }}</p>
            <p class="text-gray-400 text-xs mt-1">Total Kelas</p>
        </div>

        {{-- Wajah Terdaftar --}}
        <div class="stat-card rose animate-fade-in-up" style="animation-delay: 0.3s">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-lg bg-hot-pink/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-hot-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-white">{{ $faceRegistered }}</p>
            <p class="text-gray-400 text-xs mt-1">Wajah Terdaftar</p>
        </div>
    </div>

    {{-- Attendance Rate Bar --}}
    <div class="glass-card p-6 animate-fade-in-up" style="animation-delay: 0.35s">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-white font-semibold">Tingkat Kehadiran Hari Ini</h3>
            <span class="text-2xl font-bold text-neon-pink">{{ $attendanceRate }}%</span>
        </div>
        <div class="w-full bg-gray-800/50 rounded-full h-3 overflow-hidden">
            <div class="h-full rounded-full bg-gradient-to-r from-neon-pink to-fuchsia transition-all duration-1000"
                 style="width: {{ $attendanceRate }}%"></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Weekly Chart --}}
        <div class="lg:col-span-2 glass-card p-6 animate-fade-in-up" style="animation-delay: 0.4s">
            <h3 class="text-white font-semibold mb-4">Statistik Kehadiran 7 Hari Terakhir</h3>
            <div class="chart-container">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>

        {{-- Recent Attendance --}}
        <div class="glass-card p-6 animate-fade-in-up" style="animation-delay: 0.45s">
            <h3 class="text-white font-semibold mb-4">Absensi Terbaru</h3>
            <div class="space-y-3 max-h-[340px] overflow-y-auto pr-2">
                @forelse($recentAttendance as $att)
                <div class="attendance-feed-item flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-neon-pink/20 to-fuchsia/20 flex items-center justify-center text-white text-xs font-bold shrink-0">
                        {{ strtoupper(substr($att->student->name ?? '?', 0, 2)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-white text-sm font-medium truncate">{{ $att->student->name ?? '-' }}</p>
                        <p class="text-gray-500 text-xs">{{ $att->student->classroom->name ?? '-' }} — {{ $att->check_in_time }}</p>
                    </div>
                    <span class="badge {{ $att->status_badge }} shrink-0">{{ ucfirst($att->status) }}</span>
                </div>
                @empty
                <div class="text-center py-8">
                    <svg class="w-12 h-12 mx-auto text-gray-700 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <p class="text-gray-500 text-sm">Belum ada absensi hari ini</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Per-Class Stats --}}
    <div class="glass-card p-6 animate-fade-in-up" style="animation-delay: 0.5s">
        <h3 class="text-white font-semibold mb-4">Kehadiran Per Kelas</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($classStats as $class)
            <div class="bg-white/5 rounded-xl p-4 border border-white/5 hover:border-neon-pink/20 transition-all">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-white font-medium">{{ $class->name }}</span>
                    <span class="text-neon-pink text-sm font-bold">{{ $class->attendance_rate }}%</span>
                </div>
                <div class="w-full bg-gray-800/50 rounded-full h-2 overflow-hidden mb-2">
                    <div class="h-full rounded-full bg-gradient-to-r from-neon-pink to-fuchsia transition-all duration-700"
                         style="width: {{ $class->attendance_rate }}%"></div>
                </div>
                <p class="text-gray-500 text-xs">{{ $class->present_count }}/{{ $class->total_students }} siswa hadir</p>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('weeklyChart');
    if (!ctx) return;

    const weeklyData = @json($weeklyData);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: weeklyData.labels,
            datasets: [
                {
                    label: 'Hadir',
                    data: weeklyData.present,
                    backgroundColor: 'rgba(255, 45, 128, 0.6)',
                    borderColor: '#ff2d80',
                    borderWidth: 1,
                    borderRadius: 6,
                },
                {
                    label: 'Terlambat',
                    data: weeklyData.late,
                    backgroundColor: 'rgba(245, 158, 11, 0.6)',
                    borderColor: '#f59e0b',
                    borderWidth: 1,
                    borderRadius: 6,
                },
                {
                    label: 'Alpha',
                    data: weeklyData.absent,
                    backgroundColor: 'rgba(168, 85, 247, 0.4)',
                    borderColor: '#a855f7',
                    borderWidth: 1,
                    borderRadius: 6,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: { color: '#9ca3af', font: { family: 'Poppins' } }
                }
            },
            scales: {
                x: {
                    ticks: { color: '#6b7280', font: { family: 'Poppins' } },
                    grid: { color: 'rgba(75, 85, 99, 0.15)' }
                },
                y: {
                    beginAtZero: true,
                    ticks: { color: '#6b7280', font: { family: 'Poppins' }, stepSize: 1 },
                    grid: { color: 'rgba(75, 85, 99, 0.15)' }
                }
            }
        }
    });
});
</script>
@endpush
