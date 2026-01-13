<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Plus, Search, Edit, Trash2, Eye, FileText } from 'lucide-vue-next';

const props = defineProps({
    exams: Object,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const status = ref(props.filters?.status || '');

const applyFilters = () => {
    router.get('/admin/exams', { search: search.value, status: status.value }, { preserveState: true });
};

const deleteExam = (exam) => {
    if (confirm(`Yakin ingin menghapus ujian "${exam.title}"?`)) {
        router.delete(`/admin/exams/${exam.id}`);
    }
};
</script>

<template>
    <AdminLayout>
        <template #title>Manajemen Ujian</template>

        <div class="animate-fade-in">
            <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center mb-6">
                <h2 class="text-white text-xl font-semibold">Daftar Ujian</h2>
                <Link href="/admin/exams/create" class="btn-primary inline-flex items-center gap-2">
                    <Plus class="w-5 h-5" />
                    Tambah Ujian
                </Link>
            </div>

            <div class="card mb-6">
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1 relative">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-white/40" />
                        <input
                            v-model="search"
                            @keyup.enter="applyFilters"
                            type="text"
                            class="input pl-11"
                            placeholder="Cari judul ujian..."
                        />
                    </div>
                    <select v-model="status" @change="applyFilters" class="select w-full sm:w-40">
                        <option value="">Semua Status</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>
                    <button @click="applyFilters" class="btn-secondary">Cari</button>
                </div>
            </div>

            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Durasi</th>
                            <th>Jumlah Soal</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="exam in exams.data" :key="exam.id">
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center">
                                        <FileText class="w-5 h-5 text-white" />
                                    </div>
                                    <div>
                                        <p class="font-medium">{{ exam.title }}</p>
                                        <p class="text-white/50 text-sm truncate max-w-xs">{{ exam.description }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ exam.duration_minutes }} menit</td>
                            <td>{{ exam.questions_count }} soal</td>
                            <td>
                                <span :class="['badge', exam.is_active ? 'badge-success' : 'badge-warning']">
                                    {{ exam.is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <Link :href="`/admin/exams/${exam.id}/questions`" class="p-2 text-purple-400 hover:bg-purple-500/20 rounded-lg" title="Kelola Soal">
                                        <Eye class="w-4 h-4" />
                                    </Link>
                                    <Link :href="`/admin/exams/${exam.id}/edit`" class="p-2 text-blue-400 hover:bg-blue-500/20 rounded-lg">
                                        <Edit class="w-4 h-4" />
                                    </Link>
                                    <button @click="deleteExam(exam)" class="p-2 text-red-400 hover:bg-red-500/20 rounded-lg">
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-if="exams.links?.length > 3" class="flex justify-center gap-2 mt-6">
                <Link
                    v-for="link in exams.links"
                    :key="link.label"
                    :href="link.url || '#'"
                    :class="[
                        'px-3 py-2 rounded-lg text-sm',
                        link.active ? 'bg-indigo-500 text-white' : 'bg-white/5 text-white/70 hover:bg-white/10',
                        !link.url && 'opacity-50 cursor-not-allowed'
                    ]"
                    v-html="link.label"
                />
            </div>
        </div>
    </AdminLayout>
</template>
