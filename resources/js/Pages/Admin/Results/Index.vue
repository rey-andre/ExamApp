<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Search, Eye, BarChart3 } from 'lucide-vue-next';

const props = defineProps({
    sessions: Object,
    exams: Array,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const examId = ref(props.filters?.exam_id || '');
const status = ref(props.filters?.status || '');

const applyFilters = () => {
    router.get('/admin/results', { 
        search: search.value, 
        exam_id: examId.value, 
        status: status.value 
    }, { preserveState: true });
};

const getStatusBadge = (status) => {
    const badges = {
        ongoing: { class: 'badge-warning', text: 'Berlangsung' },
        completed: { class: 'badge-success', text: 'Selesai' },
        disqualified: { class: 'badge-danger', text: 'Diskualifikasi' },
    };
    return badges[status] || { class: 'badge-info', text: status };
};
</script>

<template>
    <AdminLayout>
        <template #title>Hasil Ujian</template>

        <div class="animate-fade-in">
            <h2 class="text-white text-xl font-semibold mb-6">Daftar Hasil Ujian</h2>

            <!-- Filters -->
            <div class="card mb-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="relative">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-white/40" />
                        <input
                            v-model="search"
                            @keyup.enter="applyFilters"
                            type="text"
                            class="input pl-11"
                            placeholder="Cari peserta..."
                        />
                    </div>
                    <select v-model="examId" @change="applyFilters" class="select">
                        <option value="">Semua Ujian</option>
                        <option v-for="exam in exams" :key="exam.id" :value="exam.id">{{ exam.title }}</option>
                    </select>
                    <select v-model="status" @change="applyFilters" class="select">
                        <option value="">Semua Status</option>
                        <option value="ongoing">Berlangsung</option>
                        <option value="completed">Selesai</option>
                        <option value="disqualified">Diskualifikasi</option>
                    </select>
                    <button @click="applyFilters" class="btn-secondary">Cari</button>
                </div>
            </div>

            <!-- Table -->
            <div v-if="sessions.data?.length" class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Peserta</th>
                            <th>Ujian</th>
                            <th>Waktu Mulai</th>
                            <th>Status</th>
                            <th>Nilai</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="session in sessions.data" :key="session.id">
                            <td>
                                <div>
                                    <p class="font-medium">{{ session.user?.name }}</p>
                                    <p class="text-white/50 text-sm">{{ session.user?.email }}</p>
                                </div>
                            </td>
                            <td>{{ session.exam?.title }}</td>
                            <td>{{ new Date(session.start_time).toLocaleString('id-ID') }}</td>
                            <td>
                                <span :class="['badge', getStatusBadge(session.status).class]">
                                    {{ getStatusBadge(session.status).text }}
                                </span>
                            </td>
                            <td>
                                <span v-if="session.score !== null" class="font-semibold">{{ session.score }}%</span>
                                <span v-else class="text-white/50">-</span>
                            </td>
                            <td>
                                <div class="flex justify-end">
                                    <Link :href="`/admin/results/${session.id}`" class="p-2 text-blue-400 hover:bg-blue-500/20 rounded-lg">
                                        <Eye class="w-4 h-4" />
                                    </Link>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-else class="card text-center py-12">
                <BarChart3 class="w-16 h-16 mx-auto mb-4 text-white/20" />
                <p class="text-white/50">Belum ada hasil ujian</p>
            </div>

            <!-- Pagination -->
            <div v-if="sessions.links?.length > 3" class="flex justify-center gap-2 mt-6">
                <Link
                    v-for="link in sessions.links"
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
