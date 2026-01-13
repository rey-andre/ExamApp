<script setup>
import { Link } from '@inertiajs/vue3';
import UserLayout from '@/Layouts/UserLayout.vue';
import { Clock, FileText, CheckCircle, Play, AlertCircle } from 'lucide-vue-next';

defineProps({
    exams: Array,
    completedSessions: Array,
});

const getSessionStatus = (session) => {
    if (!session) return null;
    if (session.status === 'ongoing') return 'ongoing';
    if (session.status === 'completed') return 'completed';
    if (session.status === 'disqualified') return 'disqualified';
    return null;
};
</script>

<template>
    <UserLayout>
        <div class="animate-fade-in">
            <!-- Welcome -->
            <div class="mb-8">
                <h1 class="text-white text-2xl font-bold mb-2">Selamat Datang! 👋</h1>
                <p class="text-white/60">Pilih ujian yang tersedia untuk memulai.</p>
            </div>

            <!-- Available Exams -->
            <h2 class="text-white text-lg font-semibold mb-4">Ujian Tersedia</h2>
            <div v-if="exams?.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                <div 
                    v-for="exam in exams" 
                    :key="exam.id"
                    class="card group"
                >
                    <div class="flex items-start gap-4 mb-4">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shrink-0">
                            <FileText class="w-6 h-6 text-white" />
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-white font-semibold">{{ exam.title }}</h3>
                            <p class="text-white/50 text-sm line-clamp-2">{{ exam.description }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 text-sm text-white/60 mb-4">
                        <span class="flex items-center gap-1">
                            <Clock class="w-4 h-4" />
                            {{ exam.duration_minutes }} menit
                        </span>
                        <span>{{ exam.questions_count }} soal</span>
                    </div>

                    <!-- Status based action -->
                    <div v-if="exam.user_session?.status === 'completed'" class="flex items-center gap-2 text-green-400">
                        <CheckCircle class="w-5 h-5" />
                        <span>Selesai - Nilai: {{ exam.user_session.score }}%</span>
                    </div>
                    <div v-else-if="exam.user_session?.status === 'disqualified'" class="flex items-center gap-2 text-red-400">
                        <AlertCircle class="w-5 h-5" />
                        <span>Diskualifikasi</span>
                    </div>
                    <div v-else-if="exam.user_session?.status === 'ongoing'">
                        <Link :href="`/exam/session/${exam.user_session.id}`" class="btn-primary w-full flex items-center justify-center gap-2">
                            <Play class="w-5 h-5" />
                            Lanjutkan Ujian
                        </Link>
                    </div>
                    <div v-else>
                        <Link :href="`/exam/${exam.id}/preflight`" class="btn-primary w-full flex items-center justify-center gap-2">
                            <Play class="w-5 h-5" />
                            Mulai Ujian
                        </Link>
                    </div>
                </div>
            </div>

            <div v-else class="card text-center py-12 mb-8">
                <FileText class="w-16 h-16 mx-auto mb-4 text-white/20" />
                <p class="text-white/50">Tidak ada ujian tersedia saat ini</p>
            </div>

            <!-- Completed Sessions -->
            <div v-if="completedSessions?.length">
                <h2 class="text-white text-lg font-semibold mb-4">Riwayat Ujian</h2>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Ujian</th>
                                <th>Tanggal</th>
                                <th>Nilai</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="session in completedSessions" :key="session.id">
                                <td>{{ session.exam?.title }}</td>
                                <td>{{ new Date(session.created_at).toLocaleDateString('id-ID') }}</td>
                                <td>
                                    <span class="font-semibold gradient-text">{{ session.score }}%</span>
                                </td>
                                <td>
                                    <Link :href="`/exam/session/${session.id}/result`" class="text-indigo-400 hover:text-indigo-300">
                                        Lihat Detail
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </UserLayout>
</template>
