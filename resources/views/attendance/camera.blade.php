@extends('layouts.app')

@section('title', 'Absensi Kamera - SmartFace Attendance')
@section('page-title', 'Absensi Kamera Real-Time')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Camera Feed --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="glass-card p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-white font-semibold flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-red-500 animate-pulse"></div>
                        LIVE - Face Recognition
                    </h3>
                    <div id="detection-status" class="badge badge-info">
                        Memuat model...
                    </div>
                </div>

                {{-- Loading --}}
                <div id="loading-state" class="text-center py-16">
                    <div class="w-16 h-16 mx-auto border-4 border-neon-pink/30 border-t-neon-pink rounded-full animate-spin mb-4"></div>
                    <p class="text-gray-400">Memuat AI Model...</p>
                    <p class="text-gray-600 text-xs mt-1" id="loading-progress">Downloading face detection models...</p>
                </div>

                {{-- Camera --}}
                <div id="camera-section" class="hidden">
                    <div class="camera-container">
                        <video id="video" autoplay muted playsinline></video>
                        <canvas id="overlay"></canvas>
                        <div class="camera-overlay">
                            <div class="scanning-line"></div>
                        </div>
                    </div>
                </div>

                {{-- Stats Bar --}}
                <div class="grid grid-cols-3 gap-3 mt-4">
                    <div class="bg-white/5 rounded-lg p-3 text-center">
                        <p class="text-2xl font-bold text-neon-pink" id="stat-detected">0</p>
                        <p class="text-gray-500 text-xs">Terdeteksi</p>
                    </div>
                    <div class="bg-white/5 rounded-lg p-3 text-center">
                        <p class="text-2xl font-bold text-emerald-400" id="stat-matched">0</p>
                        <p class="text-gray-500 text-xs">Cocok</p>
                    </div>
                    <div class="bg-white/5 rounded-lg p-3 text-center">
                        <p class="text-2xl font-bold text-amber-400" id="stat-unknown">0</p>
                        <p class="text-gray-500 text-xs">Tidak Dikenal</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Attendance Feed --}}
        <div class="space-y-4">
            <div class="glass-card p-6 h-full max-h-[700px] flex flex-col">
                <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
                    📝 Live Attendance Feed
                    <span class="badge badge-success text-xs" id="feed-count">0</span>
                </h3>

                <div id="attendance-feed" class="flex-1 overflow-y-auto space-y-3 pr-1">
                    <div class="text-center py-8 text-gray-500" id="feed-empty">
                        <svg class="w-12 h-12 mx-auto text-gray-700 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-sm">Menunggu deteksi wajah...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<script>
const CSRF_TOKEN = '{{ csrf_token() }}';
let faceMatcher = null;
let isModelLoaded = false;
let isProcessing = false;
let recentlyMarked = new Set(); // Prevent duplicate marks within 30 seconds
let stats = { detected: 0, matched: 0, unknown: 0 };
let feedCount = 0;

async function init() {
    await loadModels();
    await loadDescriptors();
    await startCamera();
}

async function loadModels() {
    const MODEL_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1.7.12/model/';
    const progress = document.getElementById('loading-progress');

    try {
        progress.textContent = 'Loading TinyFaceDetector...';
        await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);

        progress.textContent = 'Loading FaceLandmark68...';
        await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);

        progress.textContent = 'Loading FaceRecognitionNet...';
        await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);

        isModelLoaded = true;
        progress.textContent = 'Model loaded! Loading face data...';
    } catch (err) {
        progress.textContent = 'Error loading models: ' + err.message;
        progress.classList.add('text-red-400');
    }
}

async function loadDescriptors() {
    const progress = document.getElementById('loading-progress');

    try {
        const response = await fetch('/api/face/descriptors');
        const result = await response.json();

        if (!result.data || result.data.length === 0) {
            progress.textContent = 'Tidak ada data wajah terdaftar. Silakan daftarkan wajah siswa terlebih dahulu.';
            progress.classList.add('text-amber-400');
            return;
        }

        const labeledDescriptors = result.data.map(student => {
            const descriptors = student.descriptors.map(d => new Float32Array(d));
            return new faceapi.LabeledFaceDescriptors(
                `${student.student_id}|${student.name}|${student.nis}`,
                descriptors
            );
        });

        faceMatcher = new faceapi.FaceMatcher(labeledDescriptors, 0.6);
        progress.textContent = `${result.data.length} siswa loaded. Starting camera...`;
    } catch (err) {
        progress.textContent = 'Error loading descriptors: ' + err.message;
        progress.classList.add('text-red-400');
    }
}

async function startCamera() {
    const video = document.getElementById('video');
    try {
        const stream = await navigator.mediaDevices.getUserMedia({
            video: { width: 640, height: 480, facingMode: 'user' }
        });
        document.getElementById('loading-state').classList.add('hidden');
        document.getElementById('camera-section').classList.remove('hidden');
        video.srcObject = stream;

        video.addEventListener('playing', () => {
            const overlay = document.getElementById('overlay');
            overlay.width = video.videoWidth;
            overlay.height = video.videoHeight;

            document.getElementById('detection-status').textContent = '🟢 Active';
            document.getElementById('detection-status').className = 'badge badge-success';

            recognitionLoop();
        });
    } catch (err) {
        document.getElementById('loading-progress').textContent = 'Kamera error: ' + err.message;
    }
}

async function recognitionLoop() {
    const video = document.getElementById('video');
    const overlay = document.getElementById('overlay');
    const ctx = overlay.getContext('2d');

    setInterval(async () => {
        if (!isModelLoaded || isProcessing) return;
        isProcessing = true;

        try {
            const detections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions())
                .withFaceLandmarks()
                .withFaceDescriptors();

            ctx.clearRect(0, 0, overlay.width, overlay.height);

            for (const det of detections) {
                const box = det.detection.box;
                stats.detected++;

                if (faceMatcher) {
                    const match = faceMatcher.findBestMatch(det.descriptor);

                    if (match.label !== 'unknown') {
                        // Matched!
                        const [studentId, name, nis] = match.label.split('|');
                        const confidence = 1 - match.distance;

                        // Draw green box
                        ctx.strokeStyle = '#10b981';
                        ctx.lineWidth = 3;
                        ctx.strokeRect(box.x, box.y, box.width, box.height);

                        // Draw label
                        ctx.fillStyle = 'rgba(16, 185, 129, 0.8)';
                        ctx.fillRect(box.x, box.y - 28, box.width, 28);
                        ctx.fillStyle = '#fff';
                        ctx.font = '14px Poppins';
                        ctx.fillText(`${name} (${(confidence * 100).toFixed(0)}%)`, box.x + 6, box.y - 8);

                        stats.matched++;

                        // Mark attendance (debounced)
                        if (!recentlyMarked.has(studentId)) {
                            recentlyMarked.add(studentId);
                            markAttendance(studentId, confidence, name, nis);
                            setTimeout(() => recentlyMarked.delete(studentId), 30000);
                        }
                    } else {
                        // Unknown
                        ctx.strokeStyle = '#ef4444';
                        ctx.lineWidth = 2;
                        ctx.strokeRect(box.x, box.y, box.width, box.height);

                        ctx.fillStyle = 'rgba(239, 68, 68, 0.8)';
                        ctx.fillRect(box.x, box.y - 28, box.width, 28);
                        ctx.fillStyle = '#fff';
                        ctx.font = '14px Poppins';
                        ctx.fillText('Tidak Dikenal', box.x + 6, box.y - 8);

                        stats.unknown++;
                    }
                } else {
                    // No descriptors loaded
                    ctx.strokeStyle = '#f59e0b';
                    ctx.lineWidth = 2;
                    ctx.strokeRect(box.x, box.y, box.width, box.height);
                }
            }

            updateStats();
        } catch (err) {
            console.error('Recognition error:', err);
        }

        isProcessing = false;
    }, 500);
}

async function markAttendance(studentId, confidence, name, nis) {
    try {
        const response = await fetch('/api/attendance/mark', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                student_id: parseInt(studentId),
                confidence: confidence,
            }),
        });

        const data = await response.json();

        if (data.success) {
            addToFeed(data.data, data.already_recorded);
        }
    } catch (err) {
        console.error('Mark attendance error:', err);
    }
}

function addToFeed(data, alreadyRecorded) {
    const feed = document.getElementById('attendance-feed');
    document.getElementById('feed-empty')?.remove();

    feedCount++;
    document.getElementById('feed-count').textContent = feedCount;

    const statusColor = data.status === 'hadir' ? 'emerald' : data.status === 'terlambat' ? 'amber' : 'blue';
    const isNew = !alreadyRecorded;

    const item = document.createElement('div');
    item.className = `attendance-feed-item ${isNew ? 'new' : ''}`;
    item.innerHTML = `
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-${statusColor}-500/20 flex items-center justify-center shrink-0">
                ${isNew ? '✅' : '📋'}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-white text-sm font-medium truncate">${data.student_name}</p>
                <p class="text-gray-500 text-xs">${data.classroom || '-'} • ${data.check_in_time}</p>
            </div>
            <div class="text-right shrink-0">
                <span class="badge badge-${statusColor === 'emerald' ? 'success' : 'warning'} text-xs">${data.status}</span>
                ${data.confidence ? `<p class="text-gray-600 text-xs mt-1">${data.confidence}</p>` : ''}
            </div>
        </div>
    `;

    feed.insertBefore(item, feed.firstChild);
}

function updateStats() {
    document.getElementById('stat-detected').textContent = stats.detected;
    document.getElementById('stat-matched').textContent = stats.matched;
    document.getElementById('stat-unknown').textContent = stats.unknown;
}

// Initialize
init();
</script>
@endpush
