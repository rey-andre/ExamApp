<script setup>
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Plus, ArrowLeft, Edit, Trash2, HelpCircle, FileText } from 'lucide-vue-next';

const props = defineProps({
    exam: Object,
    questions: Object,
});

const deleteQuestion = (question) => {
    if (confirm('Yakin ingin menghapus soal ini?')) {
        router.delete(`/admin/questions/${question.id}`);
    }
};
</script>

<template>
    <AdminLayout>
        <template #title>Kelola Soal</template>

        <div class="animate-fade-in">
            <Link href="/admin/exams" class="inline-flex items-center gap-2 text-white/50 hover:text-white mb-6">
                <ArrowLeft class="w-4 h-4" />
                Kembali ke Daftar Ujian
            </Link>

            <!-- Exam Info -->
            <div class="card mb-6">
                <div class="flex flex-col sm:flex-row gap-4 justify-between">
                    <div>
                        <h2 class="text-white text-xl font-semibold">{{ exam.title }}</h2>
                        <p class="text-white/50 mt-1">{{ exam.description }}</p>
                        <div class="flex gap-4 mt-3 text-sm text-white/70">
                            <span>⏱️ {{ exam.duration_minutes }} menit</span>
                            <span>📝 {{ questions.data?.length || 0 }} soal</span>
                        </div>
                    </div>
                    <Link :href="`/admin/exams/${exam.id}/questions/create`" class="btn-primary inline-flex items-center gap-2 self-start">
                        <Plus class="w-5 h-5" />
                        Tambah Soal
                    </Link>
                </div>
            </div>

            <!-- Questions List -->
            <div v-if="questions.data?.length" class="space-y-4">
                <div 
                    v-for="(question, index) in questions.data" 
                    :key="question.id"
                    class="card"
                >
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shrink-0">
                            <span class="text-white font-bold">{{ index + 1 }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex-1">
                                    <span :class="['badge mb-2', question.type === 'multiple_choice' ? 'badge-info' : 'badge-warning']">
                                        {{ question.type === 'multiple_choice' ? 'Pilihan Ganda' : 'Essay' }}
                                    </span>
                                    <p class="text-white">{{ question.question_text }}</p>
                                    
                                    <div v-if="question.type === 'multiple_choice' && question.options" class="mt-3 space-y-1">
                                        <div 
                                            v-for="(option, key) in question.options" 
                                            :key="key"
                                            :class="['text-sm py-1 px-2 rounded', key === question.correct_answer ? 'bg-green-500/20 text-green-400' : 'text-white/70']"
                                        >
                                            <span class="font-semibold">{{ key }}.</span> {{ option }}
                                            <span v-if="key === question.correct_answer" class="ml-2">✓</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex gap-2 shrink-0">
                                    <Link :href="`/admin/exams/${exam.id}/questions/${question.id}/edit`" class="p-2 text-blue-400 hover:bg-blue-500/20 rounded-lg">
                                        <Edit class="w-4 h-4" />
                                    </Link>
                                    <button @click="deleteQuestion(question)" class="p-2 text-red-400 hover:bg-red-500/20 rounded-lg">
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-else class="card text-center py-12">
                <HelpCircle class="w-16 h-16 mx-auto mb-4 text-white/20" />
                <p class="text-white/50 mb-4">Belum ada soal untuk ujian ini</p>
                <Link :href="`/admin/exams/${exam.id}/questions/create`" class="btn-primary inline-flex items-center gap-2">
                    <Plus class="w-5 h-5" />
                    Tambah Soal Pertama
                </Link>
            </div>
        </div>
    </AdminLayout>
</template>
