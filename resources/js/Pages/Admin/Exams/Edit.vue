<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ArrowLeft } from 'lucide-vue-next';

const props = defineProps({
    exam: Object,
});

const form = useForm({
    title: props.exam.title,
    description: props.exam.description || '',
    duration_minutes: props.exam.duration_minutes,
    is_active: props.exam.is_active,
});

const submit = () => {
    form.put(`/admin/exams/${props.exam.id}`);
};
</script>

<template>
    <AdminLayout>
        <template #title>Edit Ujian</template>

        <div class="animate-fade-in max-w-2xl">
            <Link href="/admin/exams" class="inline-flex items-center gap-2 text-white/50 hover:text-white mb-6">
                <ArrowLeft class="w-4 h-4" />
                Kembali
            </Link>

            <div class="card">
                <h2 class="text-white text-xl font-semibold mb-6">Edit Ujian: {{ exam.title }}</h2>

                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <label class="label">Judul Ujian</label>
                        <input v-model="form.title" type="text" class="input" required />
                        <p v-if="form.errors.title" class="text-red-400 text-sm mt-1">{{ form.errors.title }}</p>
                    </div>

                    <div>
                        <label class="label">Deskripsi</label>
                        <textarea v-model="form.description" class="input" rows="3"></textarea>
                        <p v-if="form.errors.description" class="text-red-400 text-sm mt-1">{{ form.errors.description }}</p>
                    </div>

                    <div>
                        <label class="label">Durasi (menit)</label>
                        <input v-model.number="form.duration_minutes" type="number" class="input" min="1" required />
                        <p v-if="form.errors.duration_minutes" class="text-red-400 text-sm mt-1">{{ form.errors.duration_minutes }}</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <input 
                            v-model="form.is_active" 
                            type="checkbox" 
                            id="is_active"
                            class="w-5 h-5 rounded bg-white/10 border-white/20 text-indigo-500 focus:ring-indigo-500"
                        />
                        <label for="is_active" class="text-white">Aktifkan ujian</label>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="submit" :disabled="form.processing" class="btn-primary">
                            {{ form.processing ? 'Menyimpan...' : 'Update' }}
                        </button>
                        <Link href="/admin/exams" class="btn-secondary">Batal</Link>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
