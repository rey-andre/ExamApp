<script setup>
import { ref, watch } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ArrowLeft, Upload } from 'lucide-vue-next';

const props = defineProps({
    exam: Object,
});

const form = useForm({
    type: 'multiple_choice',
    question_text: '',
    question_image: null,
    options: {
        A: '',
        B: '',
        C: '',
        D: '',
    },
    correct_answer: 'A',
});

const imagePreview = ref(null);

const handleImageUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.question_image = file;
        imagePreview.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    form.post(`/admin/exams/${props.exam.id}/questions`, {
        forceFormData: true,
    });
};
</script>

<template>
    <AdminLayout>
        <template #title>Tambah Soal</template>

        <div class="animate-fade-in max-w-3xl">
            <Link :href="`/admin/exams/${exam.id}/questions`" class="inline-flex items-center gap-2 text-white/50 hover:text-white mb-6">
                <ArrowLeft class="w-4 h-4" />
                Kembali ke {{ exam.title }}
            </Link>

            <div class="card">
                <h2 class="text-white text-xl font-semibold mb-6">Tambah Soal Baru</h2>

                <form @submit.prevent="submit" class="space-y-5">
                    <!-- Type -->
                    <div>
                        <label class="label">Tipe Soal</label>
                        <select v-model="form.type" class="select">
                            <option value="multiple_choice">Pilihan Ganda</option>
                            <option value="essay">Essay</option>
                        </select>
                    </div>

                    <!-- Question Text -->
                    <div>
                        <label class="label">Pertanyaan</label>
                        <textarea v-model="form.question_text" class="input" rows="4" required placeholder="Tulis pertanyaan di sini..."></textarea>
                        <p v-if="form.errors.question_text" class="text-red-400 text-sm mt-1">{{ form.errors.question_text }}</p>
                    </div>

                    <!-- Question Image -->
                    <div>
                        <label class="label">Gambar (Opsional)</label>
                        <div class="flex items-center gap-4">
                            <label class="btn-secondary cursor-pointer inline-flex items-center gap-2">
                                <Upload class="w-4 h-4" />
                                Upload Gambar
                                <input type="file" @change="handleImageUpload" accept="image/*" class="hidden" />
                            </label>
                            <span v-if="form.question_image" class="text-white/50 text-sm">{{ form.question_image.name }}</span>
                        </div>
                        <img v-if="imagePreview" :src="imagePreview" class="mt-4 max-w-xs rounded-lg" />
                    </div>

                    <!-- Options (for multiple choice) -->
                    <div v-if="form.type === 'multiple_choice'" class="space-y-4">
                        <label class="label">Opsi Jawaban</label>
                        <div v-for="key in ['A', 'B', 'C', 'D']" :key="key" class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-white font-semibold shrink-0">{{ key }}</span>
                            <input 
                                v-model="form.options[key]" 
                                type="text" 
                                class="input flex-1" 
                                :placeholder="`Opsi ${key}`"
                                required
                            />
                        </div>
                        <p v-if="form.errors.options" class="text-red-400 text-sm">{{ form.errors.options }}</p>
                    </div>

                    <!-- Correct Answer -->
                    <div v-if="form.type === 'multiple_choice'">
                        <label class="label">Jawaban Benar</label>
                        <select v-model="form.correct_answer" class="select w-32">
                            <option v-for="key in ['A', 'B', 'C', 'D']" :key="key" :value="key">{{ key }}</option>
                        </select>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="submit" :disabled="form.processing" class="btn-primary">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Soal' }}
                        </button>
                        <Link :href="`/admin/exams/${exam.id}/questions`" class="btn-secondary">Batal</Link>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
