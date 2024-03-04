<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue'
import axios from 'axios';

const pacientes = [
    {nome: 'Paciente 1'},
    {nome: 'Paciente 2'},
    {nome: 'Paciente 3'},
    {nome: 'Paciente 4'},
    {nome: 'Paciente 5'},
    {nome: 'Paciente 6'},
    {nome: 'Paciente 7'},
    {nome: 'Paciente 8'},
]
</script>

<template>
    <AppLayout title="Pacientes">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Seus Pacientes
            </h2>
        </template>

        <div class="sm:py-8 py-4">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
                <div class="flex justify-end mx-3">
                    <AuraRegularButton>
                        <p>Adicionar Paciente</p>
                    </AuraRegularButton>
                </div>
                <div class="grid sm:grid-cols-3 grid-cols-1 gap-3 mx-3">
                    <a v-for="paciente in pacientes" :key="paciente" :href="route('web.paciente', 1)"
                    class="bg-white shadow-md rounded-2xl sm:mx-0 p-2 hover:bg-gray-200 hover:shadow-none transition duration-300">
                        <div class="w-full flex flex-row justify-start items-center space-x-4">
                            <img src="../../../../../public/storage/default_no_gender.jpg" alt="pacientes"
                            class="h-12 w-12 rounded-xl inline-block object-cover flex-shrink-0">
                            <p>{{ paciente.nome }}</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
