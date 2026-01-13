<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import * as faceapi from 'face-api.js';
import { Camera, Clock, AlertTriangle, ArrowLeft, ArrowRight, Send } from 'lucide-vue-next';

const props = defineProps({
    session: Object,
    remainingSeconds: Number,
});

// Refs
const videoRef = ref(null);
const currentQuestionIndex = ref(0);
const answers = ref({});
const warningCount = ref(0);
const showWarning = ref(false);
const warningMessage = ref('');
const isSubmitting = ref(false);
const modelsLoaded = ref(false);
const timeLeft = ref(props.remainingSeconds);
let timerInterval = null;
let faceDetectionInterval = null;

// Computed
const currentQuestion = computed(() => 
    props.session?.exam?.questions?.[currentQuestionIndex.value]
);

const totalQuestions = computed(() => 
    props.session?.exam?.questions?.length || 0
);

const formattedTime = computed(() => {
    const minutes = Math.floor(timeLeft.value / 60);
    const seconds = timeLeft.value % 60;
    return `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
});

const isTimeWarning = computed(() => timeLeft.value <= 60);

// Init existing answers
onMounted(async () => {
    // Load existing answers
    props.session?.answers?.forEach(answer => {
        answers.value[answer.question_id] = answer.answer;
    });

    // Start timer
    timerInterval = setInterval(() => {
        if (timeLeft.value > 0) {
            timeLeft.value--;
        } else {
            handleTimeUp();
        }
    }, 1000);

    // Setup camera and face detection
    await setupCamera();
    await loadFaceApiModels();
    startFaceDetection();
});

onUnmounted(() => {
    if (timerInterval) clearInterval(timerInterval);
    if (faceDetectionInterval) clearInterval(faceDetectionInterval);
    stopCamera();
});

const setupCamera = async () => {
    try {
        const stream = await navigator.mediaDevices.getUserMedia({ video: true });
        if (videoRef.value) {
            videoRef.value.srcObject = stream;
        }
    } catch (error) {
        console.error('Camera error:', error);
        showWarning.value = true;
        warningMessage.value = 'Gagal mengakses kamera!';
    }
};

const loadFaceApiModels = async () => {
    try {
        await faceapi.nets.tinyFaceDetector.loadFromUri('/models');
        modelsLoaded.value = true;
    } catch (error) {
        console.error('Failed to load face-api models:', error);
    }
};

const startFaceDetection = () => {
    faceDetectionInterval = setInterval(async () => {
        if (!videoRef.value || !modelsLoaded.value) return;

        try {
            const detections = await faceapi.detectAllFaces(
                videoRef.value,
                new faceapi.TinyFaceDetectorOptions()
            );

            if (detections.length === 0) {
                warningCount.value++;
                showWarning.value = true;
                warningMessage.value = `Wajah tidak terdeteksi! (${warningCount.value}/5)`;
                logIncident('no_face');

                if (warningCount.value >= 5) {
                    handleDisqualification();
                }
            } else if (detections.length > 1) {
                logIncident('multiple_faces');
                warningMessage.value = 'Multiple faces detected!';
                showWarning.value = true;
                setTimeout(() => { if (warningMessage.value === 'Multiple faces detected!') showWarning.value = false; }, 2000);
            } else {
                warningCount.value = 0;
                showWarning.value = false;
            }
        } catch (error) {
            console.error('Face detection error:', error);
        }
    }, 1000);
};

const logIncident = async (incidentType) => {
    try {
        await fetch(`/exam/session/${props.session.id}/proctoring`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            },
            body: JSON.stringify({ incident_type: incidentType }),
        });
    } catch (error) {
        console.error('Failed to log incident:', error);
    }
};

const handleDisqualification = async () => {
    try {
        await fetch(`/exam/session/${props.session.id}/disqualify`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            },
        });
        stopCamera();
        router.visit(`/exam/session/${props.session.id}/result`);
    } catch (error) {
        console.error('Disqualification error:', error);
    }
};

const saveAnswer = async (questionId, answer) => {
    answers.value[questionId] = answer;
    try {
        await fetch(`/exam/session/${props.session.id}/answer`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            },
            body: JSON.stringify({ question_id: questionId, answer }),
        });
    } catch (error) {
        console.error('Failed to save answer:', error);
    }
};

const selectOption = (questionId, option) => {
    saveAnswer(questionId, option);
};

const updateEssayAnswer = (questionId, event) => {
    saveAnswer(questionId, event.target.value);
};

const goToQuestion = (index) => {
    if (index >= 0 && index < totalQuestions.value) {
        currentQuestionIndex.value = index;
    }
};

const handleTimeUp = () => {
    submitExam();
};

const submitExam = async () => {
    if (isSubmitting.value) return;
    
    if (!confirm('Yakin ingin menyelesaikan ujian?')) return;
    
    isSubmitting.value = true;
    stopCamera();
    router.post(`/exam/session/${props.session.id}/submit`);
};

const stopCamera = () => {
    if (videoRef.value?.srcObject) {
        videoRef.value.srcObject.getTracks().forEach(track => track.stop());
    }
};
</script>

<template>
    <div class="min-h-screen">
        <!-- Warning Overlay -->
        <div v-if="showWarning && warningCount >= 3" class="warning-overlay">
            <div class="text-center">
                <AlertTriangle class="w-24 h-24 mx-auto mb-4 text-white" />
                <h2 class="text-white text-3xl font-bold mb-2">{{ warningMessage }}</h2>
                <p class="text-white/80">Hadapkan wajah ke kamera!</p>
            </div>
        </div>

        <!-- Header -->
        <header class="glass sticky top-0 z-40 px-4 py-3">
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                <h1 class="text-white font-semibold truncate">{{ session.exam?.title }}</h1>
                <div :class="['timer', isTimeWarning && 'warning']">
                    <Clock class="w-5 h-5 inline mr-2" />
                    {{ formattedTime }}
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto p-4 flex flex-col lg:flex-row gap-4">
            <!-- Question Panel -->
            <div class="flex-1 order-2 lg:order-1">
                <div class="card min-h-[400px] flex flex-col">
                    <!-- Question Header -->
                    <div class="flex items-center justify-between mb-4 pb-4 border-b border-white/10">
                        <span class="badge badge-info">
                            Soal {{ currentQuestionIndex + 1 }} / {{ totalQuestions }}
                        </span>
                        <span :class="['badge', currentQuestion?.type === 'multiple_choice' ? 'badge-success' : 'badge-warning']">
                            {{ currentQuestion?.type === 'multiple_choice' ? 'Pilihan Ganda' : 'Essay' }}
                        </span>
                    </div>

                    <!-- Question Content -->
                    <div class="flex-1">
                        <p class="text-white text-lg mb-6">{{ currentQuestion?.question_text }}</p>

                        <img 
                            v-if="currentQuestion?.question_image" 
                            :src="`/storage/${currentQuestion.question_image}`" 
                            class="max-w-md rounded-lg mb-6"
                        />

                        <!-- Multiple Choice Options -->
                        <div v-if="currentQuestion?.type === 'multiple_choice'" class="space-y-3">
                            <button
                                v-for="(option, key) in currentQuestion.options"
                                :key="key"
                                @click="selectOption(currentQuestion.id, key)"
                                :class="[
                                    'w-full text-left p-4 rounded-xl border transition-all',
                                    answers[currentQuestion.id] === key 
                                        ? 'bg-indigo-500/20 border-indigo-500 text-white' 
                                        : 'bg-white/5 border-white/10 text-white/80 hover:border-white/30'
                                ]"
                            >
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-white/10 mr-3 font-semibold">{{ key }}</span>
                                {{ option }}
                            </button>
                        </div>

                        <!-- Essay Answer -->
                        <div v-else>
                            <textarea
                                :value="answers[currentQuestion?.id] || ''"
                                @input="updateEssayAnswer(currentQuestion.id, $event)"
                                class="input min-h-[200px]"
                                placeholder="Tulis jawaban Anda di sini..."
                            ></textarea>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="flex items-center justify-between mt-6 pt-4 border-t border-white/10">
                        <button 
                            @click="goToQuestion(currentQuestionIndex - 1)"
                            :disabled="currentQuestionIndex === 0"
                            class="btn-secondary flex items-center gap-2 disabled:opacity-50"
                        >
                            <ArrowLeft class="w-4 h-4" />
                            Sebelumnya
                        </button>

                        <button 
                            v-if="currentQuestionIndex < totalQuestions - 1"
                            @click="goToQuestion(currentQuestionIndex + 1)"
                            class="btn-primary flex items-center gap-2"
                        >
                            Selanjutnya
                            <ArrowRight class="w-4 h-4" />
                        </button>
                        
                        <button 
                            v-else
                            @click="submitExam"
                            :disabled="isSubmitting"
                            class="btn-primary flex items-center gap-2"
                        >
                            <Send class="w-4 h-4" />
                            {{ isSubmitting ? 'Mengirim...' : 'Selesai' }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="w-full lg:w-80 order-1 lg:order-2 space-y-4">
                <!-- Camera -->
                <div class="card">
                    <h3 class="text-white font-semibold mb-3 flex items-center gap-2">
                        <Camera class="w-5 h-5" />
                        Proctoring
                        <span v-if="showWarning" class="badge badge-danger ml-auto">Warning</span>
                    </h3>
                    <div :class="['camera-frame aspect-video', showWarning && 'warning']">
                        <video ref="videoRef" autoplay muted playsinline class="w-full h-full object-cover" />
                    </div>
                    <p v-if="showWarning" class="text-red-400 text-sm mt-2 text-center">{{ warningMessage }}</p>
                </div>

                <!-- Question Navigator -->
                <div class="card">
                    <h3 class="text-white font-semibold mb-3">Navigasi Soal</h3>
                    <div class="grid grid-cols-5 gap-2">
                        <button
                            v-for="(q, i) in session.exam?.questions"
                            :key="q.id"
                            @click="goToQuestion(i)"
                            :class="[
                                'w-10 h-10 rounded-lg font-semibold text-sm transition-all',
                                currentQuestionIndex === i 
                                    ? 'bg-indigo-500 text-white' 
                                    : answers[q.id] 
                                        ? 'bg-green-500/20 text-green-400 border border-green-500/30' 
                                        : 'bg-white/5 text-white/70 hover:bg-white/10'
                            ]"
                        >
                            {{ i + 1 }}
                        </button>
                    </div>
                    <div class="flex gap-4 mt-4 text-xs text-white/50">
                        <span class="flex items-center gap-1">
                            <span class="w-3 h-3 rounded bg-green-500/20 border border-green-500/30"></span>
                            Terjawab
                        </span>
                        <span class="flex items-center gap-1">
                            <span class="w-3 h-3 rounded bg-indigo-500"></span>
                            Aktif
                        </span>
                    </div>
                </div>

                <!-- Submit Button -->
                <button 
                    @click="submitExam"
                    :disabled="isSubmitting"
                    class="btn-danger w-full flex items-center justify-center gap-2"
                >
                    <Send class="w-4 h-4" />
                    {{ isSubmitting ? 'Mengirim...' : 'Selesaikan Ujian' }}
                </button>
            </div>
        </div>
    </div>
</template>
