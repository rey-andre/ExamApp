<script setup>
import { ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Plus, Search, Edit, Trash2, UserCircle } from 'lucide-vue-next';

const props = defineProps({
    users: Object,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const role = ref(props.filters?.role || '');

const applyFilters = () => {
    router.get('/admin/users', { search: search.value, role: role.value }, { preserveState: true });
};

const deleteUser = (user) => {
    if (confirm(`Yakin ingin menghapus ${user.name}?`)) {
        router.delete(`/admin/users/${user.id}`);
    }
};
</script>

<template>
    <AdminLayout>
        <template #title>Manajemen User</template>

        <div class="animate-fade-in">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center mb-6">
                <h2 class="text-white text-xl font-semibold">Daftar User</h2>
                <Link href="/admin/users/create" class="btn-primary inline-flex items-center gap-2">
                    <Plus class="w-5 h-5" />
                    Tambah User
                </Link>
            </div>

            <!-- Filters -->
            <div class="card mb-6">
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1 relative">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-white/40" />
                        <input
                            v-model="search"
                            @keyup.enter="applyFilters"
                            type="text"
                            class="input pl-11"
                            placeholder="Cari nama atau email..."
                        />
                    </div>
                    <select v-model="role" @change="applyFilters" class="select w-full sm:w-40">
                        <option value="">Semua Role</option>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                    </select>
                    <button @click="applyFilters" class="btn-secondary">Cari</button>
                </div>
            </div>

            <!-- Table -->
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Terdaftar</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="user in users.data" :key="user.id">
                            <td>
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                                        <span class="text-white text-sm font-semibold">{{ user.name.charAt(0) }}</span>
                                    </div>
                                    {{ user.name }}
                                </div>
                            </td>
                            <td>{{ user.email }}</td>
                            <td>
                                <span :class="['badge', user.role === 'admin' ? 'badge-info' : 'badge-success']">
                                    {{ user.role }}
                                </span>
                            </td>
                            <td>{{ new Date(user.created_at).toLocaleDateString('id-ID') }}</td>
                            <td>
                                <div class="flex justify-end gap-2">
                                    <Link :href="`/admin/users/${user.id}/edit`" class="p-2 text-blue-400 hover:bg-blue-500/20 rounded-lg">
                                        <Edit class="w-4 h-4" />
                                    </Link>
                                    <button @click="deleteUser(user)" class="p-2 text-red-400 hover:bg-red-500/20 rounded-lg">
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="users.links?.length > 3" class="flex justify-center gap-2 mt-6">
                <Link
                    v-for="link in users.links"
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
