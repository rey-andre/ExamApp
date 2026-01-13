<script setup>
import { Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ArrowLeft, CheckCircle, XCircle, AlertTriangle, Clock } from 'lucide-vue-next';

const props = defineProps({
    session: Object,
});

const getStatusInfo = (status) => {
    const info = {
        ongoing: { class: 'badge-warning', text: 'Berlangsung', icon: Clock },
        completed: { class: 'badge-success', text: 'Selesai', icon: CheckCircle },
        disqualified: { class: 'badge-danger', text: 'Diskualifikasi', icon: XCircle },
    };
    return info[status] || { class: 'badge-info', text: status, icon: Clock };
};

const isCorrect = (answer, question) => {
    if (question.type === 'essay') return null;
    return answer?.answer?.toLowerCase() === question.correct_answer?.toLowerCase();
};
</script>

<template>
    <AdminLayout>
        <template #title>Detail Hasil</template>

        <div class="animate-fade-in">
            <Link href="/admin/results" class="inline-flex items-center gap-2 text-white/50 hover:text-white mb-6">
                <ArrowLeft class="w-4 h-4" />
                Kembali ke Daftar Hasil
            </Link>

            <!-- Session Info -->
            <div class="card mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div>
                        <p class="text-white/50 text-sm">Peserta</p>
                        <p class="text-white font-semibold">{{ session.user?.name }}</p>
                        <p class="text-white/70 text-sm">{{ session.user?.email }}</p>
                    </div>
                    <div>
                        <p class="text-white/50 text-sm">Ujian</p>
                        <p class="text-white font-semibold">{{ session.exam?.title }}</p>
                    </div>
                    <div>
                        <p class="text-white/50 text-sm">Status</p>
                        <span :class="['badge', getStatusInfo(session.status).class]">
                            <component :is="getStatusInfo(session.status).icon" class="w-4 h-4 mr-1" />
                            {{ getStatusInfo(session.status).text }}
                        </span>
                    </div>
                    <div>
                        <p class="text-white/50 text-sm">Nilai</p>
                        <p v-if="session.score !== null" class="text-3xl font-bold gradient-text">{{ session.score }}%</p>
                        <p v-else class="text-white/50">-</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-6 pt-6 border-t border-white/10">
                    <div>
                        <p class="text-white/50 text-sm">Waktu Mulai</p>
                        <p class="text-white">{{ new Date(session.start_time).toLocaleString('id-ID') }}</p>
                    </div>
                    <div>
                        <p class="text-white/50 text-sm">Waktu Selesai</p>
                        <p class="text-white">{{ session.end_time ? new Date(session.end_time).toLocaleString('id-ID') : '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Proctoring Logs -->
            <div v-if="session.proctoring_logs?.length" class="card mb-6">
                <h3 class="text-white text-lg font-semibold mb-4 flex items-center gap-2">
                    <AlertTriangle class="w-5 h-5 text-yellow-400" />
                    Log Proctoring ({{ session.proctoring_logs.length }} insiden)
                </h3>
                <div class="space-y-3">
                    <div 
                        v-for="log in session.proctoring_logs" 
                        :key="log.id"
                        class="flex items-center gap-4 p-3 bg-white/5 rounded-lg"
                    >
                        <span :class="['badge', log.incident_type === 'no_face' ? 'badge-warning' : 'badge-danger']">
                            {{ log.incident_type === 'no_face' ? 'Wajah Tidak Terdeteksi' : 'Multiple Faces' }}
                        </span>
                        <span class="text-white/70 text-sm">{{ new Date(log.detected_at).toLocaleString('id-ID') }}</span>
                    </div>
                </div>
            </div>

            <!-- Answers -->
            <div class="card">
                <h3 class="text-white text-lg font-semibold mb-4">Jawaban</h3>
                <div class="space-y-4">
                    <div 
                        v-for="(question, index) in session.exam?.questions" 
                        :key="question.id"
                        :class="['p-4 rounded-lg', isCorrect(session.answers?.find(a => a.question_id === question.id), question) === true ? 'bg-green-500/10 border border-green-500/30' : isCorrect(session.answers?.find(a => a.question_id === question.id), question) === false ? 'bg-red-500/10 border border-red-500/30' : 'bg-white/5']"
                    >
                        <div class="flex items-start gap-4">
                            <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-white font-semibold shrink-0">{{ index + 1 }}</span>
                            <div class="flex-1">
                                <p class="text-white mb-2">{{ question.question_text }}</p>
                                
                                <div v-if="question.type === 'multiple_choice'" class="space-y-1 mt-3">
                                    <div 
                                        v-for="(option, key) in question.options" 
                                        :key="key"
                                        :class="['text-sm py-1 px-2 rounded', 
                                            key === question.correct_answer ? 'bg-green-500/20 text-green-400' : 
                                            session.answers?.find(a => a.question_id === question.id)?.answer === key && key !== question.correct_answer ? 'bg-red-500/20 text-red-400' :
                                            'text-white/70']"
                                    >
                                        <span class="font-semibold">{{ key }}.</span> {{ option }}
                                        <span v-if="key === question.correct_answer" class="ml-2">✓ Benar</span>
                                        <span v-if="session.answers?.find(a => a.question_id === question.id)?.answer === key && key !== question.correct_answer" class="ml-2">✗ Jawaban Peserta</span>
                                    </div>
                                </div>

                                <div v-else class="mt-3">
                                    <p class="text-white/50 text-sm">Jawaban:</p>
                                    <p class="text-white bg-white/5 p-3 rounded-lg mt-1">
                                        {{ session.answers?.find(a => a.question_id === question.id)?.answer || '(Tidak dijawab)' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
