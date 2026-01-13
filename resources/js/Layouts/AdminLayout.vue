<script setup>
import { ref } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import { LayoutDashboard, Users, FileText, HelpCircle, BarChart3, LogOut, Menu, X } from 'lucide-vue-next';

const page = usePage();
const sidebarOpen = ref(false);

const navigation = [
    { name: 'Dashboard', href: '/admin/dashboard', icon: LayoutDashboard },
    { name: 'Users', href: '/admin/users', icon: Users },
    { name: 'Exams', href: '/admin/exams', icon: FileText },
    { name: 'Results', href: '/admin/results', icon: BarChart3 },
];

const isActive = (href) => {
    return window.location.pathname.startsWith(href);
};

const logout = () => {
    router.post('/logout');
};
</script>

<template>
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside 
            :class="[
                'sidebar fixed inset-y-0 left-0 z-50 w-64 transform transition-transform duration-300 lg:translate-x-0',
                sidebarOpen ? 'translate-x-0' : '-translate-x-full'
            ]"
        >
            <div class="flex flex-col h-full">
                <!-- Logo -->
                <div class="flex items-center gap-3 p-6 border-b border-white/10">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                        <span class="text-white font-bold text-lg">F</span>
                    </div>
                    <span class="gradient-text text-xl font-bold">FreExam</span>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 p-4 space-y-1">
                    <Link
                        v-for="item in navigation"
                        :key="item.name"
                        :href="item.href"
                        :class="[
                            'sidebar-link',
                            isActive(item.href) ? 'active' : ''
                        ]"
                    >
                        <component :is="item.icon" class="w-5 h-5" />
                        {{ item.name }}
                    </Link>
                </nav>

                <!-- User Info -->
                <div class="p-4 border-t border-white/10">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                            <span class="text-white font-semibold">
                                {{ page.props.auth?.user?.name?.charAt(0) || 'A' }}
                            </span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-white font-medium truncate">{{ page.props.auth?.user?.name }}</p>
                            <p class="text-white/50 text-sm truncate">Admin</p>
                        </div>
                    </div>
                    <button @click="logout" class="sidebar-link w-full text-red-400 hover:text-red-300 hover:bg-red-500/10">
                        <LogOut class="w-5 h-5" />
                        Logout
                    </button>
                </div>
            </div>
        </aside>

        <!-- Mobile sidebar backdrop -->
        <div 
            v-if="sidebarOpen"
            class="fixed inset-0 bg-black/50 z-40 lg:hidden"
            @click="sidebarOpen = false"
        />

        <!-- Main content -->
        <div class="flex-1 lg:ml-64">
            <!-- Top bar -->
            <header class="glass sticky top-0 z-30 px-4 py-3 lg:px-6 flex items-center gap-4">
                <button 
                    @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden text-white p-2 rounded-lg hover:bg-white/10"
                >
                    <Menu v-if="!sidebarOpen" class="w-6 h-6" />
                    <X v-else class="w-6 h-6" />
                </button>
                <h1 class="text-white text-lg font-semibold">
                    <slot name="title">Dashboard</slot>
                </h1>
            </header>

            <!-- Page content -->
            <main class="p-4 lg:p-6">
                <slot />
            </main>
        </div>
    </div>
</template>
