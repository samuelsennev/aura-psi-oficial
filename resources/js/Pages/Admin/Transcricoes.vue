<script setup>
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import { useForm } from '@inertiajs/vue3';
import axios from 'axios';
import { router } from '@inertiajs/vue3'
import {useToast} from 'vue-toast-notification';
import 'vue-toast-notification/dist/theme-sugar.css';

const toast = useToast();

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

function destroy(id) {
    let confirmation = confirm('Deseja realmente deletar o áudio?' + id)

    if (confirmation) {

        router.delete(route('transcriptions.destroy', id), {
            onSuccess: page => {
                toast.open({
                    message: 'Deletado com sucesso!',
                    type: 'success',
                    position: 'top-right',
                    duration: 4000
                });
            },
            onError: errors => {
                toast.open({
                    message: 'Oops! houve um erro ao deletar o áudio.',
                    type: 'error',
                    position: 'top-right',
                    duration: 4000
                })
            },

        })
    }
}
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
                <div v-for="transcricao in transcricoes" :key="transcricao.id"
                    class="w-full bg-white rounded-2xl shadow-md p-4 space-y-4">
                    <div class="w-full flex items-center justify-between">
                        <div class="flex items-center justify-start space-x-4">
                            <img src="../../../../public/icons/default_no_gender.jpg" alt="user"
                                class="w-12 h-12 rounded-lg">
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
                            <p class="text-gray-600">Enviar por <span class="font-semibold text-aura">{{
                                getReceivedAt(transcricao.receive_at).toLocaleUpperCase() }}</span></p>
                        </div>

                        <!-- User info -->
                        <p>{{ transcricao.user.email }}</p>
                        <p>{{ transcricao.user.celular }}</p>
                    </div>

                    <!-- Download button -->
                    <div class="w-full flex items-center justify-end gap-3">
                        <a class="flex text-sm items-center gap-1 p-2 px-4 bg-aura text-white rounded-2xl shadow-md hover:bg-indigo-400 hover:shadow-none transition duration-300"
                            :href="'/storage' + transcricao.audio_path.replace('/public', '')" target="_blank">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>

                            <span>Download</span>
                        </a>
                        <a @click="destroy(transcricao.id)"
                            class="flex text-sm items-center cursor-pointer gap-1 p-2 px-4 bg-red-600 text-white rounded-2xl shadow-md hover:bg-red-400 hover:shadow-none transition duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>

                            <span>Apagar</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
