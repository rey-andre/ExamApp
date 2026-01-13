<script setup>
import { ref } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import { LayoutDashboard, LogOut, Menu, X } from 'lucide-vue-next';

const page = usePage();
const menuOpen = ref(false);

const logout = () => {
    router.post('/logout');
};
</script>

<template>
    <div class="min-h-screen">
        <!-- Header -->
        <header class="glass sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
                <!-- Logo -->
                <Link href="/user/dashboard" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                        <span class="text-white font-bold text-lg">F</span>
                    </div>
                    <span class="gradient-text text-xl font-bold">FreExam</span>
                </Link>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-6">
                    <Link href="/user/dashboard" class="text-white/70 hover:text-white transition-colors">
                        Dashboard
                    </Link>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                            <span class="text-white font-semibold text-sm">
                                {{ page.props.auth?.user?.name?.charAt(0) || 'U' }}
                            </span>
                        </div>
                        <span class="text-white">{{ page.props.auth?.user?.name }}</span>
                        <button @click="logout" class="text-red-400 hover:text-red-300 p-2">
                            <LogOut class="w-5 h-5" />
                        </button>
                    </div>
                </nav>

                <!-- Mobile menu button -->
                <button 
                    @click="menuOpen = !menuOpen"
                    class="md:hidden text-white p-2"
                >
                    <Menu v-if="!menuOpen" class="w-6 h-6" />
                    <X v-else class="w-6 h-6" />
                </button>
            </div>

            <!-- Mobile menu -->
            <div v-if="menuOpen" class="md:hidden border-t border-white/10 px-4 py-4">
                <div class="space-y-4">
                    <Link href="/user/dashboard" class="block text-white/70 hover:text-white">
                        Dashboard
                    </Link>
                    <div class="flex items-center gap-3 pt-4 border-t border-white/10">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                            <span class="text-white font-semibold text-sm">
                                {{ page.props.auth?.user?.name?.charAt(0) || 'U' }}
                            </span>
                        </div>
                        <span class="text-white flex-1">{{ page.props.auth?.user?.name }}</span>
                        <button @click="logout" class="text-red-400 hover:text-red-300 p-2">
                            <LogOut class="w-5 h-5" />
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main content -->
        <main class="max-w-7xl mx-auto px-4 py-8">
            <slot />
        </main>
    </div>
</template>
