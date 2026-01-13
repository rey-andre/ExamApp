<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import UserLayout from '@/Layouts/UserLayout.vue';
import { Trophy, CheckCircle, XCircle, AlertCircle, Home } from 'lucide-vue-next';

const props = defineProps({
    session: Object,
});

const statusInfo = computed(() => {
    const info = {
        completed: { 
            icon: Trophy, 
            color: 'from-green-500 to-emerald-500',
            title: 'Ujian Selesai!',
            message: 'Selamat! Anda telah menyelesaikan ujian.'
        },
        disqualified: { 
            icon: XCircle, 
            color: 'from-red-500 to-orange-500',
            title: 'Diskualifikasi',
            message: 'Anda telah didiskualifikasi karena pelanggaran proctoring.'
        },
    };
    return info[props.session.status] || info.completed;
});

const correctCount = computed(() => {
    if (!props.session.answers || !props.session.exam?.questions) return 0;
    
    return props.session.answers.filter(answer => {
        const question = props.session.exam.questions.find(q => q.id === answer.question_id);
        if (!question || question.type !== 'multiple_choice') return false;
        return answer.answer?.toLowerCase() === question.correct_answer?.toLowerCase();
    }).length;
});

const totalMC = computed(() => {
    return props.session.exam?.questions?.filter(q => q.type === 'multiple_choice').length || 0;
});
</script>

<template>
    <UserLayout>
        <div class="animate-fade-in max-w-3xl mx-auto">
            <!-- Result Header -->
            <div class="card text-center mb-6">
                <div :class="['w-24 h-24 mx-auto rounded-2xl bg-gradient-to-br flex items-center justify-center mb-6', statusInfo.color]">
                    <component :is="statusInfo.icon" class="w-12 h-12 text-white" />
                </div>
                
                <h1 class="text-white text-2xl font-bold mb-2">{{ statusInfo.title }}</h1>
                <p class="text-white/60 mb-6">{{ statusInfo.message }}</p>

                <div v-if="session.status === 'completed'" class="inline-block">
                    <div class="text-6xl font-bold gradient-text mb-2">{{ session.score }}%</div>
                    <p class="text-white/60">Nilai Anda</p>
                </div>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="card text-center">
                    <p class="text-white/50 text-sm">Ujian</p>
                    <p class="text-white font-semibold">{{ session.exam?.title }}</p>
                </div>
                <div class="card text-center">
                    <p class="text-white/50 text-sm">Total Soal</p>
                    <p class="text-white font-semibold">{{ session.exam?.questions?.length }}</p>
                </div>
                <div class="card text-center">
                    <p class="text-white/50 text-sm">Benar (PG)</p>
                    <p class="text-green-400 font-semibold">{{ correctCount }} / {{ totalMC }}</p>
                </div>
                <div class="card text-center">
                    <p class="text-white/50 text-sm">Waktu Selesai</p>
                    <p class="text-white font-semibold">{{ session.end_time ? new Date(session.end_time).toLocaleTimeString('id-ID') : '-' }}</p>
                </div>
            </div>

            <!-- Answer Review -->
            <div class="card mb-6">
                <h3 class="text-white text-lg font-semibold mb-4">Review Jawaban</h3>
                <div class="space-y-4">
                    <div 
                        v-for="(question, index) in session.exam?.questions" 
                        :key="question.id"
                        class="p-4 bg-white/5 rounded-xl"
                    >
                        <div class="flex items-start gap-4">
                            <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-white font-semibold shrink-0">
                                {{ index + 1 }}
                            </span>
                            <div class="flex-1">
                                <p class="text-white mb-3">{{ question.question_text }}</p>
                                
                                <div v-if="question.type === 'multiple_choice'">
                                    <div 
                                        v-for="(option, key) in question.options" 
                                        :key="key"
                                        :class="['text-sm py-1 px-2 rounded mb-1', 
                                            key === question.correct_answer ? 'bg-green-500/20 text-green-400' : 
                                            session.answers?.find(a => a.question_id === question.id)?.answer === key ? 'bg-red-500/20 text-red-400' :
                                            'text-white/60']"
                                    >
                                        <span class="font-semibold">{{ key }}.</span> {{ option }}
                                        <CheckCircle v-if="key === question.correct_answer" class="inline w-4 h-4 ml-1" />
                                        <XCircle v-if="session.answers?.find(a => a.question_id === question.id)?.answer === key && key !== question.correct_answer" class="inline w-4 h-4 ml-1" />
                                    </div>
                                </div>

                                <div v-else class="bg-white/5 p-3 rounded-lg">
                                    <p class="text-white/50 text-sm mb-1">Jawaban Anda:</p>
                                    <p class="text-white">{{ session.answers?.find(a => a.question_id === question.id)?.answer || '(Tidak dijawab)' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Back to Dashboard -->
            <div class="text-center">
                <Link href="/user/dashboard" class="btn-primary inline-flex items-center gap-2">
                    <Home class="w-5 h-5" />
                    Kembali ke Dashboard
                </Link>
            </div>
        </div>
    </UserLayout>
</template>
