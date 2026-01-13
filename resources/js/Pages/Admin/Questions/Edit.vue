<script setup>
import { ref } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ArrowLeft, Upload } from 'lucide-vue-next';

const props = defineProps({
    exam: Object,
    question: Object,
});

const form = useForm({
    type: props.question.type,
    question_text: props.question.question_text,
    question_image: null,
    options: props.question.options || { A: '', B: '', C: '', D: '' },
    correct_answer: props.question.correct_answer || 'A',
});

const imagePreview = ref(props.question.question_image ? `/storage/${props.question.question_image}` : null);

const handleImageUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.question_image = file;
        imagePreview.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    form.post(`/admin/exams/${props.exam.id}/questions/${props.question.id}`, {
        _method: 'put',
        forceFormData: true,
    });
};
</script>

<template>
    <AdminLayout>
        <template #title>Edit Soal</template>

        <div class="animate-fade-in max-w-3xl">
            <Link :href="`/admin/exams/${exam.id}/questions`" class="inline-flex items-center gap-2 text-white/50 hover:text-white mb-6">
                <ArrowLeft class="w-4 h-4" />
                Kembali ke {{ exam.title }}
            </Link>

            <div class="card">
                <h2 class="text-white text-xl font-semibold mb-6">Edit Soal</h2>

                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <label class="label">Tipe Soal</label>
                        <select v-model="form.type" class="select">
                            <option value="multiple_choice">Pilihan Ganda</option>
                            <option value="essay">Essay</option>
                        </select>
                    </div>

                    <div>
                        <label class="label">Pertanyaan</label>
                        <textarea v-model="form.question_text" class="input" rows="4" required></textarea>
                        <p v-if="form.errors.question_text" class="text-red-400 text-sm mt-1">{{ form.errors.question_text }}</p>
                    </div>

                    <div>
                        <label class="label">Gambar (Opsional)</label>
                        <div class="flex items-center gap-4">
                            <label class="btn-secondary cursor-pointer inline-flex items-center gap-2">
                                <Upload class="w-4 h-4" />
                                {{ imagePreview ? 'Ganti Gambar' : 'Upload Gambar' }}
                                <input type="file" @change="handleImageUpload" accept="image/*" class="hidden" />
                            </label>
                        </div>
                        <img v-if="imagePreview" :src="imagePreview" class="mt-4 max-w-xs rounded-lg" />
                    </div>

                    <div v-if="form.type === 'multiple_choice'" class="space-y-4">
                        <label class="label">Opsi Jawaban</label>
                        <div v-for="key in ['A', 'B', 'C', 'D']" :key="key" class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-white font-semibold shrink-0">{{ key }}</span>
                            <input v-model="form.options[key]" type="text" class="input flex-1" required />
                        </div>
                    </div>

                    <div v-if="form.type === 'multiple_choice'">
                        <label class="label">Jawaban Benar</label>
                        <select v-model="form.correct_answer" class="select w-32">
                            <option v-for="key in ['A', 'B', 'C', 'D']" :key="key" :value="key">{{ key }}</option>
                        </select>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="submit" :disabled="form.processing" class="btn-primary">
                            {{ form.processing ? 'Menyimpan...' : 'Update Soal' }}
                        </button>
                        <Link :href="`/admin/exams/${exam.id}/questions`" class="btn-secondary">Batal</Link>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
