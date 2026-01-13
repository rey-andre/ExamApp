<script setup>
import { ref, onMounted, nextTick } from 'vue';
import { router, Link } from '@inertiajs/vue3';
import { Camera, CheckCircle, XCircle, AlertTriangle, ArrowLeft } from 'lucide-vue-next';

const props = defineProps({
    exam: Object,
});

const cameraPermission = ref('pending'); // pending, granted, denied
const videoRef = ref(null);
const isLoading = ref(false);
const cameraStream = ref(null);

onMounted(async () => {
    await checkCameraPermission();
});

const checkCameraPermission = async () => {
    try {
        const stream = await navigator.mediaDevices.getUserMedia({ video: true });
        cameraStream.value = stream;
        cameraPermission.value = 'granted';
        
        // Wait for DOM to update, then assign stream to video
        await nextTick();
        if (videoRef.value) {
            videoRef.value.srcObject = stream;
        }
    } catch (error) {
        console.error('Camera permission error:', error);
        cameraPermission.value = 'denied';
    }
};

const stopCamera = () => {
    if (videoRef.value?.srcObject) {
        videoRef.value.srcObject.getTracks().forEach(track => track.stop());
    }
};

const startExam = () => {
    isLoading.value = true;
    stopCamera();
    router.post(`/exam/${props.exam.id}/start`);
};
</script>

<template>
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-2xl w-full">
            <Link href="/user/dashboard" class="inline-flex items-center gap-2 text-white/50 hover:text-white mb-6">
                <ArrowLeft class="w-4 h-4" />
                Kembali ke Dashboard
            </Link>

            <div class="card">
                <!-- Header -->
                <div class="text-center mb-8">
                    <h1 class="text-white text-2xl font-bold mb-2">Persiapan Ujian</h1>
                    <p class="text-white/60">{{ exam.title }}</p>
                </div>

                <!-- Exam Info -->
                <div class="bg-white/5 rounded-xl p-4 mb-6">
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div>
                            <p class="text-white/50 text-sm">Durasi</p>
                            <p class="text-white font-semibold">{{ exam.duration_minutes }} menit</p>
                        </div>
                        <div>
                            <p class="text-white/50 text-sm">Jumlah Soal</p>
                            <p class="text-white font-semibold">{{ exam.questions_count || '-' }} soal</p>
                        </div>
                    </div>
                </div>

                <!-- Camera Preview -->
                <div class="mb-6">
                    <h3 class="text-white font-semibold mb-3 flex items-center gap-2">
                        <Camera class="w-5 h-5" />
                        Pengecekan Kamera
                    </h3>
                    
                    <div 
                        :class="['camera-frame aspect-video bg-black/50 flex items-center justify-center overflow-hidden', 
                            cameraPermission === 'denied' && 'warning']"
                    >
                        <video 
                            v-if="cameraPermission === 'granted'"
                            ref="videoRef" 
                            autoplay 
                            muted 
                            playsinline
                            class="w-full h-full object-cover"
                        />
                        
                        <div v-else-if="cameraPermission === 'pending'" class="text-center">
                            <div class="animate-spin w-8 h-8 border-4 border-indigo-500 border-t-transparent rounded-full mx-auto mb-3"></div>
                            <p class="text-white/70">Meminta izin kamera...</p>
                        </div>

                        <div v-else class="text-center p-6">
                            <XCircle class="w-12 h-12 text-red-500 mx-auto mb-3" />
                            <p class="text-white font-semibold mb-2">Akses Kamera Ditolak</p>
                            <p class="text-white/70 text-sm">Anda harus mengizinkan akses kamera untuk melanjutkan ujian.</p>
                            <button @click="checkCameraPermission" class="btn-secondary mt-4">
                                Coba Lagi
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Rules -->
                <div class="bg-yellow-500/10 border border-yellow-500/30 rounded-xl p-4 mb-6">
                    <h3 class="text-yellow-400 font-semibold mb-3 flex items-center gap-2">
                        <AlertTriangle class="w-5 h-5" />
                        Peraturan Proctoring
                    </h3>
                    <ul class="text-white/70 text-sm space-y-2">
                        <li>• Wajah harus terlihat di kamera selama ujian berlangsung</li>
                        <li>• Jika wajah tidak terdeteksi 5x berturut-turut, Anda akan <span class="text-red-400 font-semibold">DIDISKUALIFIKASI</span></li>
                        <li>• Jika terdeteksi lebih dari satu wajah, akan dicatat sebagai pelanggaran</li>
                        <li>• Pastikan ruangan memiliki pencahayaan yang cukup</li>
                    </ul>
                </div>

                <!-- Status -->
                <div class="flex items-center gap-3 mb-6">
                    <component 
                        :is="cameraPermission === 'granted' ? CheckCircle : XCircle" 
                        :class="['w-6 h-6', cameraPermission === 'granted' ? 'text-green-500' : 'text-red-500']" 
                    />
                    <span class="text-white">
                        {{ cameraPermission === 'granted' ? 'Kamera siap' : 'Kamera belum siap' }}
                    </span>
                </div>

                <!-- Actions -->
                <div class="flex gap-4">
                    <button 
                        @click="startExam" 
                        :disabled="cameraPermission !== 'granted' || isLoading"
                        class="btn-primary flex-1 flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        {{ isLoading ? 'Memulai...' : 'Mulai Ujian' }}
                    </button>
                    <Link href="/user/dashboard" class="btn-secondary">Batal</Link>
                </div>
            </div>
        </div>
    </div>
</template>
