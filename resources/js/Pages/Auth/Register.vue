<script setup>
import { ref } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { User, Mail, Lock, Eye, EyeOff } from 'lucide-vue-next';

const showPassword = ref(false);
const showPasswordConfirm = ref(false);

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <h2 class="text-white text-xl font-semibold mb-6 text-center">Daftar Akun</h2>

        <form @submit.prevent="submit" class="space-y-5">
            <!-- Name -->
            <div>
                <label class="label">Nama Lengkap</label>
                <div class="relative">
                    <User class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-white/40" />
                    <input
                        v-model="form.name"
                        type="text"
                        class="input pl-11"
                        placeholder="John Doe"
                        required
                        autofocus
                    />
                </div>
                <p v-if="form.errors.name" class="text-red-400 text-sm mt-1">{{ form.errors.name }}</p>
            </div>

            <!-- Email -->
            <div>
                <label class="label">Email</label>
                <div class="relative">
                    <Mail class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-white/40" />
                    <input
                        v-model="form.email"
                        type="email"
                        class="input pl-11"
                        placeholder="nama@email.com"
                        required
                    />
                </div>
                <p v-if="form.errors.email" class="text-red-400 text-sm mt-1">{{ form.errors.email }}</p>
            </div>

            <!-- Password -->
            <div>
                <label class="label">Password</label>
                <div class="relative">
                    <Lock class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-white/40" />
                    <input
                        v-model="form.password"
                        :type="showPassword ? 'text' : 'password'"
                        class="input pl-11 pr-11"
                        placeholder="••••••••"
                        required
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

            <!-- Confirm Password -->
            <div>
                <label class="label">Konfirmasi Password</label>
                <div class="relative">
                    <Lock class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-white/40" />
                    <input
                        v-model="form.password_confirmation"
                        :type="showPasswordConfirm ? 'text' : 'password'"
                        class="input pl-11 pr-11"
                        placeholder="••••••••"
                        required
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

            <!-- Submit -->
            <button
                type="submit"
                :disabled="form.processing"
                class="btn-primary w-full flex items-center justify-center gap-2"
            >
                <span v-if="form.processing">Loading...</span>
                <span v-else>Daftar</span>
            </button>
        </form>

        <template #footer>
            <p class="text-white/50">
                Sudah punya akun?
                <Link href="/login" class="text-indigo-400 hover:text-indigo-300">Login</Link>
            </p>
        </template>
    </GuestLayout>
</template>
