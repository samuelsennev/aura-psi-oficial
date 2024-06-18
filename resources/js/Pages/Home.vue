<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    pacientes: Object,
});
</script>

<template>
    <AppLayout title="Home">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Olá, {{ $page.props.auth.user.nome.split(' ')[0] }}!
            </h2>
        </template>

        <div class="sm:py-8 py-4 mx-3">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-2">
                <p class="text-lg">Compromissos de hoje:</p>
                <div class="w-full bg-white rounded-2xl shadow-md p-3" v-for="paciente in pacientes" :key="paciente">
                    {{ paciente.nome }}
                </div>
            </div>
        </div>
    </AppLayout>
</template>
