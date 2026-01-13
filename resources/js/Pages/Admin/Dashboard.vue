<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Users, FileText, BarChart3, AlertTriangle, CheckCircle, XCircle } from 'lucide-vue-next';

defineProps({
    stats: Object,
    recentSessions: Array,
});

const statCards = [
    { key: 'total_users', label: 'Total Peserta', icon: Users, color: 'from-blue-500 to-cyan-500' },
    { key: 'total_exams', label: 'Total Ujian', icon: FileText, color: 'from-purple-500 to-pink-500' },
    { key: 'completed_sessions', label: 'Selesai', icon: CheckCircle, color: 'from-green-500 to-emerald-500' },
    { key: 'disqualified_sessions', label: 'Diskualifikasi', icon: XCircle, color: 'from-red-500 to-orange-500' },
];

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
        <template #title>Dashboard</template>

        <div class="animate-fade-in">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div 
                    v-for="stat in statCards" 
                    :key="stat.key"
                    class="card group"
                >
                    <div class="flex items-center gap-4">
                        <div :class="['w-12 h-12 rounded-xl bg-gradient-to-br flex items-center justify-center', stat.color]">
                            <component :is="stat.icon" class="w-6 h-6 text-white" />
                        </div>
                        <div>
                            <p class="text-white/50 text-sm">{{ stat.label }}</p>
                            <p class="text-white text-2xl font-bold">{{ stats[stat.key] || 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Sessions -->
            <div class="card">
                <h3 class="text-white text-lg font-semibold mb-4">Sesi Terbaru</h3>
                
                <div v-if="recentSessions?.length" class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Peserta</th>
                                <th>Ujian</th>
                                <th>Status</th>
                                <th>Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="session in recentSessions" :key="session.id">
                                <td>{{ session.user?.name }}</td>
                                <td>{{ session.exam?.title }}</td>
                                <td>
                                    <span :class="['badge', getStatusBadge(session.status).class]">
                                        {{ getStatusBadge(session.status).text }}
                                    </span>
                                </td>
                                <td>{{ session.score !== null ? session.score + '%' : '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <div v-else class="text-center py-8 text-white/50">
                    <BarChart3 class="w-12 h-12 mx-auto mb-2 opacity-50" />
                    <p>Belum ada sesi ujian</p>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
