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

const form = useForm({
    audio: null,
});

function downloadAudio(id) {
    const url = route('api.admin.download.audio', id);
    window.location.href = url;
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
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-2">
                <p class="text-gray-600">Solicitações</p>
                <div class="w-full bg-white rounded-2xl shadow-md p-4">
                    <div v-for="transcricao in transcricoes" :key="transcricao.id" class="space-y-4">
                        <div class="w-full flex items-center justify-between">
                            <div class="flex items-center justify-start space-x-4">
                                <img src="../../../../public/icons/default_no_gender.jpg" alt="user" class="w-12 h-12 rounded-lg">
                                <p>{{ transcricao.user.nome }}</p>
                            </div>

                            <div class="flex items-center justify-end space-x-4">
                                <div :class="statusColor[transcricao.status] + ' rounded-lg shadow-md px-2 py-1'">
                                    <p>{{ status[transcricao.status] }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Audio info -->
                        <div class="w-full flex items-center justify-start space-x-2">
                            <p class="text-gray-600">Audio Path:</p>
                            <p>{{ transcricao.audio_path }}</p>
                        </div>

                        <!-- Download button -->
                        <div class="w-full flex items-center justify-end">
                            <AuraRegularButton @click="downloadAudio(transcricao.id)">
                                Download audio
                            </AuraRegularButton>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
