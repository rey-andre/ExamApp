<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center gap-3 mb-4">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/30">
                        <span class="text-white font-bold text-2xl">F</span>
                    </div>
                </div>
                <h1 class="gradient-text text-3xl font-bold">FreExam</h1>
                <p class="text-white/50 mt-2">Platform Psikotes Online</p>
            </div>

            <!-- Card -->
            <div class="card">
                <slot />
            </div>

            <!-- Footer links -->
            <div class="mt-6 text-center">
                <slot name="footer" />
            </div>
        </div>
    </div>
</template>
