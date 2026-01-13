<script setup>
import { ref } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { ArrowLeft, Eye, EyeOff } from 'lucide-vue-next';

const props = defineProps({
    user: Object,
});

const showPassword = ref(false);
const showPasswordConfirm = ref(false);

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    password: '',
    password_confirmation: '',
    role: props.user.role,
});

const submit = () => {
    form.put(`/admin/users/${props.user.id}`);
};
</script>

<template>
    <AdminLayout>
        <template #title>Edit User</template>

        <div class="animate-fade-in max-w-2xl">
            <Link href="/admin/users" class="inline-flex items-center gap-2 text-white/50 hover:text-white mb-6">
                <ArrowLeft class="w-4 h-4" />
                Kembali
            </Link>

            <div class="card">
                <h2 class="text-white text-xl font-semibold mb-6">Edit User: {{ user.name }}</h2>

                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <label class="label">Nama Lengkap</label>
                        <input v-model="form.name" type="text" class="input" required />
                        <p v-if="form.errors.name" class="text-red-400 text-sm mt-1">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label class="label">Email</label>
                        <input v-model="form.email" type="email" class="input" required />
                        <p v-if="form.errors.email" class="text-red-400 text-sm mt-1">{{ form.errors.email }}</p>
                    </div>

                    <div>
                        <label class="label">Password Baru (kosongkan jika tidak diubah)</label>
                        <div class="relative">
                            <input 
                                v-model="form.password" 
                                :type="showPassword ? 'text' : 'password'" 
                                class="input pr-11"
                            />
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-white/40 hover:text-white/70"
                            >
                                <EyeOff v-if="showPassword" class="w-5 h-5" />
                                <Eye v-else class="w-5 h-5" />
                            </button>
                        </div>
                        <p v-if="form.errors.password" class="text-red-400 text-sm mt-1">{{ form.errors.password }}</p>
                    </div>

                    <div v-if="form.password">
                        <label class="label">Konfirmasi Password Baru</label>
                        <div class="relative">
                            <input 
                                v-model="form.password_confirmation" 
                                :type="showPasswordConfirm ? 'text' : 'password'" 
                                class="input pr-11"
                            />
                            <button
                                type="button"
                                @click="showPasswordConfirm = !showPasswordConfirm"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-white/40 hover:text-white/70"
                            >
                                <EyeOff v-if="showPasswordConfirm" class="w-5 h-5" />
                                <Eye v-else class="w-5 h-5" />
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="label">Role</label>
                        <select v-model="form.role" class="select">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                        <p v-if="form.errors.role" class="text-red-400 text-sm mt-1">{{ form.errors.role }}</p>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button type="submit" :disabled="form.processing" class="btn-primary">
                            {{ form.processing ? 'Menyimpan...' : 'Update' }}
                        </button>
                        <Link href="/admin/users" class="btn-secondary">Batal</Link>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
