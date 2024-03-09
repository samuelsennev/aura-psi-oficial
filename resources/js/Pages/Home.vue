<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
</script>

<template>
    <AppLayout title="Home">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Olá, {{ $page.props.auth.user.nome.split(' ')[0] }}!
            </h2>
        </template>

        <div class="sm:py-8 py-4">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-md rounded-2xl sm:mx-0 mx-3">
                    Teste
                </div>
            </div>
        </div>
    </AppLayout>
</template>
