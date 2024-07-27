<script setup>
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { useForm } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps({
    transcricoes: Object,
});

const status = {
    '0': 'Pendente',
    '1': 'Em andamento',
    '2': 'Concluído',
};

const statusColor = {
    '0': 'bg-yellow-200',
    '1': 'bg-blue-200',
    '2': 'bg-green-200',
};

const dateFormat = (date) => {
    // Format date to 'dd/mm/yyyy hh:mm'
    const d = new Date(date);
    const day = d.getDate().toString().padStart(2, '0');
    const month = (d.getMonth() + 1).toString().padStart(2, '0');

    return `${day}/${month}/${d.getFullYear()} ${d.getHours()}:${d.getMinutes()}`;
};

const getReceivedAt = (location) => {
    if (location == '1') {
        return 'e-mail';
    }

    return 'whatsapp';
};

const getCorrectPath = (path) => {
    const new_path = path.replace('/public', '');
};
</script>

<template>
    <AppLayout title="Audios">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Solicitações de Transcrição
            </h2>
        </template>

        <div class="sm:py-8 py-4 mx-3">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
                <p class="text-gray-600">Solicitações</p>
                <div v-for="transcricao in transcricoes" :key="transcricao.id" class="w-full bg-white rounded-2xl shadow-md p-4 space-y-4">
                    <div class="w-full flex items-center justify-between">
                        <div class="flex items-center justify-start space-x-4">
                            <img src="../../../../public/icons/default_no_gender.jpg" alt="user" class="w-12 h-12 rounded-lg">
                            <div class="">
                                <p>{{ transcricao.user.nome }}</p>
                                <p class="text-gray-500 text-sm">{{ dateFormat(transcricao.created_at) }}</p>
                            </div>
                        </div>

                        <div class="flex items-center justify-end space-x-4">
                            <div :class="statusColor[transcricao.status] + ' rounded-lg shadow-md px-2 py-1'">
                                <p>{{ status[transcricao.status] }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="content">
                        <!-- Audio info -->
                        <div class="w-full flex items-center justify-start space-x-2">
                            <p class="text-gray-600">Audio Path:</p>
                            <p>{{ transcricao.audio_path }}</p>
                        </div>

                        <!-- Você receberá no... -->
                        <div class="w-full flex items-center justify-start space-x-2">
                            <p class="text-gray-600">Enviar por <span class="font-semibold text-aura">{{ getReceivedAt(transcricao.receive_at).toLocaleUpperCase() }}</span></p>
                        </div>

                        <!-- User info -->
                        <p>{{ transcricao.user.email }}</p>
                        <p>{{ transcricao.user.celular }}</p>
                    </div>

                    <!-- Download button -->
                    <div class="w-full flex items-center justify-end">
                        <a class="p-2 px-4 bg-aura text-white rounded-2xl shadow-md hover:bg-indigo-400 hover:shadow-none transition duration-300"
                        :href="'/storage' + transcricao.audio_path.replace('/public', '')" target="_blank">
                            Download áudio
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
