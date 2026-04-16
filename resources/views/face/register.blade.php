@extends('layouts.app')

@section('title', 'Capture Wajah - {{ $student->name }}')
@section('page-title', 'Registrasi Wajah: ' . $student->name)

@section('content')
<div class="space-y-6">
    {{-- Student Info --}}
    <div class="glass-card p-4 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-neon-pink/20 to-fuchsia/20 flex items-center justify-center text-white font-bold">
            {{ strtoupper(substr($student->name, 0, 2)) }}
        </div>
        <div>
            <h3 class="text-white font-semibold">{{ $student->name }}</h3>
            <p class="text-gray-400 text-sm">NIS: {{ $student->nis }} | Kelas: {{ $student->classroom->name ?? '-' }}</p>
        </div>
        <div class="ml-auto">
            <span class="badge {{ $student->face_registered ? 'badge-success' : 'badge-danger' }}">
                {{ $student->faceEncodings->count() }} encoding tersimpan
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Camera --}}
        <div class="space-y-4">
            <div class="glass-card p-6">
                <h3 class="text-white font-semibold mb-4">📷 Capture Wajah</h3>

                {{-- Loading State --}}
                <div id="loading-state" class="text-center py-12">
                    <div class="w-12 h-12 mx-auto border-4 border-neon-pink/30 border-t-neon-pink rounded-full animate-spin mb-4"></div>
                    <p class="text-gray-400 text-sm">Memuat model face-api.js...</p>
                    <p class="text-gray-600 text-xs mt-1" id="loading-detail">Ini mungkin memerlukan beberapa detik...</p>
                </div>

                {{-- Camera Feed --}}
                <div id="camera-section" class="hidden">
                    <div class="camera-container mb-4">
                        <video id="video" autoplay muted playsinline></video>
                        <canvas id="overlay"></canvas>
                        <div class="camera-overlay">
                            <div class="scanning-line"></div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <button onclick="captureDescriptor('front')" class="btn-glow flex-1 text-center text-sm" id="btn-capture-front">
                            📸 Capture Depan
                        </button>
                        <button onclick="captureDescriptor('left')" class="btn-secondary flex-1 text-center text-sm" id="btn-capture-left">
                            ↩️ Kiri
                        </button>
                        <button onclick="captureDescriptor('right')" class="btn-secondary flex-1 text-center text-sm" id="btn-capture-right">
                            ↪️ Kanan
                        </button>
                    </div>

                    <p id="capture-status" class="text-gray-500 text-xs mt-3 text-center"></p>
                </div>
            </div>
        </div>

        {{-- Captured Results --}}
        <div class="space-y-4">
            <div class="glass-card p-6">
                <h3 class="text-white font-semibold mb-4">📋 Data Wajah yang Dicapture</h3>

                <div id="captured-list" class="space-y-3 mb-4">
                    <p class="text-gray-500 text-sm text-center py-4" id="no-capture-msg">Belum ada capture. Arahkan wajah ke kamera lalu klik tombol capture.</p>
                </div>

                <button onclick="submitDescriptors()" id="btn-save" class="btn-glow w-full text-center hidden" disabled>
                    💾 Simpan Semua Data Wajah
                </button>
            </div>

            {{-- Existing Encodings --}}
            @if($existingEncodings->count() > 0)
            <div class="glass-card p-6">
                <h3 class="text-white font-semibold mb-4">📂 Data Wajah Tersimpan</h3>
                <div class="space-y-2">
                    @foreach($existingEncodings as $enc)
                    <div class="flex items-center justify-between p-3 bg-white/5 rounded-lg" id="encoding-{{ $enc->id }}">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-emerald-500/20 flex items-center justify-center">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-white text-sm font-medium capitalize">{{ $enc->label }}</p>
                                <p class="text-gray-500 text-xs">{{ $enc->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <button onclick="deleteEncoding({{ $enc->id }})" class="text-red-400 hover:text-red-300 text-sm">
                            Hapus
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<script>
const STUDENT_ID = {{ $student->id }};
const CSRF_TOKEN = '{{ csrf_token() }}';
let capturedDescriptors = [];
let isModelLoaded = false;

async function loadModels() {
    const MODEL_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1.7.12/model/';
    const loadingDetail = document.getElementById('loading-detail');

    try {
        loadingDetail.textContent = 'Loading TinyFaceDetector...';
        await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);

        loadingDetail.textContent = 'Loading FaceLandmark68...';
        await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);

        loadingDetail.textContent = 'Loading FaceRecognitionNet...';
        await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);

        isModelLoaded = true;
        document.getElementById('loading-state').classList.add('hidden');
        document.getElementById('camera-section').classList.remove('hidden');
        startCamera();
    } catch (err) {
        loadingDetail.textContent = 'Error: ' + err.message;
        loadingDetail.classList.add('text-red-400');
    }
}

async function startCamera() {
    const video = document.getElementById('video');
    try {
        const stream = await navigator.mediaDevices.getUserMedia({
            video: { width: 640, height: 480, facingMode: 'user' }
        });
        video.srcObject = stream;

        video.addEventListener('playing', () => {
            const overlay = document.getElementById('overlay');
            overlay.width = video.videoWidth;
            overlay.height = video.videoHeight;
            detectLoop();
        });
    } catch (err) {
        document.getElementById('capture-status').textContent = 'Error: Kamera tidak tersedia - ' + err.message;
    }
}

async function detectLoop() {
    const video = document.getElementById('video');
    const overlay = document.getElementById('overlay');
    const ctx = overlay.getContext('2d');

    setInterval(async () => {
        if (!isModelLoaded) return;

        const detections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions())
            .withFaceLandmarks();

        ctx.clearRect(0, 0, overlay.width, overlay.height);

        detections.forEach(det => {
            const box = det.detection.box;
            ctx.strokeStyle = '#ff2d80';
            ctx.lineWidth = 2;
            ctx.strokeRect(box.x, box.y, box.width, box.height);

            // Draw landmarks
            ctx.fillStyle = '#ff2d80';
            det.landmarks.positions.forEach(pt => {
                ctx.beginPath();
                ctx.arc(pt.x, pt.y, 1.5, 0, 2 * Math.PI);
                ctx.fill();
            });
        });
    }, 200);
}

async function captureDescriptor(label) {
    if (!isModelLoaded) return;

    const video = document.getElementById('video');
    const status = document.getElementById('capture-status');

    status.textContent = '⏳ Mendeteksi wajah...';
    status.className = 'text-amber-400 text-xs mt-3 text-center';

    const detection = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
        .withFaceLandmarks()
        .withFaceDescriptor();

    if (!detection) {
        status.textContent = '❌ Wajah tidak terdeteksi. Pastikan wajah terlihat jelas di kamera.';
        status.className = 'text-red-400 text-xs mt-3 text-center';
        return;
    }

    const descriptor = Array.from(detection.descriptor);
    capturedDescriptors.push({ descriptor, label });

    // Update UI
    const list = document.getElementById('captured-list');
    document.getElementById('no-capture-msg')?.remove();

    const item = document.createElement('div');
    item.className = 'flex items-center justify-between p-3 bg-neon-pink/5 rounded-lg border border-neon-pink/20 animate-fade-in-up';
    item.innerHTML = `
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-neon-pink/20 flex items-center justify-center">
                <svg class="w-4 h-4 text-neon-pink" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <div>
                <p class="text-white text-sm font-medium capitalize">${label}</p>
                <p class="text-gray-500 text-xs">128-dim descriptor captured</p>
            </div>
        </div>
        <span class="badge badge-success">✓</span>
    `;
    list.appendChild(item);

    // Show save button
    const saveBtn = document.getElementById('btn-save');
    saveBtn.classList.remove('hidden');
    saveBtn.disabled = false;

    status.textContent = `✅ Capture ${label} berhasil! (Total: ${capturedDescriptors.length})`;
    status.className = 'text-emerald-400 text-xs mt-3 text-center';
}

async function submitDescriptors() {
    if (capturedDescriptors.length === 0) return;

    const btn = document.getElementById('btn-save');
    btn.disabled = true;
    btn.textContent = '⏳ Menyimpan...';

    try {
        const response = await fetch(`/face/register/${STUDENT_ID}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
            },
            body: JSON.stringify({ descriptors: capturedDescriptors }),
        });

        const data = await response.json();

        if (data.success) {
            btn.textContent = '✅ Tersimpan!';
            btn.className = 'w-full text-center py-3 px-6 rounded-xl font-semibold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30';
            setTimeout(() => window.location.reload(), 1500);
        } else {
            throw new Error(data.message || 'Gagal menyimpan');
        }
    } catch (err) {
        btn.textContent = '❌ Gagal: ' + err.message;
        btn.disabled = false;
        setTimeout(() => { btn.textContent = '💾 Simpan Semua Data Wajah'; }, 3000);
    }
}

async function deleteEncoding(id) {
    if (!confirm('Hapus data wajah ini?')) return;

    try {
        await fetch(`/face/encoding/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'Accept': 'application/json',
            },
        });
        document.getElementById(`encoding-${id}`)?.remove();
    } catch (err) {
        alert('Gagal menghapus: ' + err.message);
    }
}

// Initialize
loadModels();
</script>
@endpush
