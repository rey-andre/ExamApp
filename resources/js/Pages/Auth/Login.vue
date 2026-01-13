<script setup>
import { ref } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Mail, Lock, Eye, EyeOff } from 'lucide-vue-next';

const showPassword = ref(false);

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <h2 class="text-white text-xl font-semibold mb-6 text-center">Login</h2>

        <form @submit.prevent="submit" class="space-y-5">
            <!-- Email -->
            <div>
                <label class="label">Email</label>
                <div class="relative">
                    <input
                        v-model="form.email"
                        type="email"
                        class="input pl-11"
                        placeholder="nama@email.com"
                        required
                        autofocus
                    />
                </div>
                <p v-if="form.errors.email" class="text-red-400 text-sm mt-1">{{ form.errors.email }}</p>
            </div>

            <!-- Password -->
            <div>
                <label class="label">Password</label>
                <div class="relative">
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

            <!-- Remember me -->
            <div class="flex items-center gap-2">
                <input
                    v-model="form.remember"
                    type="checkbox"
                    id="remember"
                    class="w-4 h-4 rounded bg-white/10 border-white/20 text-indigo-500 focus:ring-indigo-500"
                />
                <label for="remember" class="text-white/70 text-sm">Ingat saya</label>
            </div>

            <!-- Submit -->
            <button
                type="submit"
                :disabled="form.processing"
                class="btn-primary w-full flex items-center justify-center gap-2"
            >
                <span v-if="form.processing">Loading...</span>
                <span v-else>Login</span>
            </button>
        </form>

        <template #footer>
            <p class="text-white/50">
                Belum punya akun?
                <Link href="/register" class="text-indigo-400 hover:text-indigo-300">Daftar</Link>
            </p>
        </template>
    </GuestLayout>
</template>
