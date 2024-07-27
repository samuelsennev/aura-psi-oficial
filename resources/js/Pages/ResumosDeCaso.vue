<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    transcricoes: Object,
});

const status = {
    '0': 'Processando',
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
</script>

<template>
    <AppLayout title="Meus Resumos">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Seus Resumos de Caso
            </h2>
        </template>

        <div class="sm:py-8 py-4 mx-3">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-2">
                <div v-if="transcricoes.length > 0">
                    <p class="text-gray-600">Seus resumos:</p>

                    <div class="w-full space-y-4">
                        <div v-for="transcricao in transcricoes" :key="transcricao.id" class="w-full bg-white rounded-2xl shadow-md p-4 space-y-4">
                            <div class="w-full flex items-center justify-between">
                                <div class="flex items-center justify-start space-x-4">
                                    <img src="../../../public/icons/default_no_gender.jpg" alt="user" class="w-12 h-12 rounded-lg">
                                    <div class="">
                                        <p>{{ $page.props.auth.user.nome }}</p>
                                        <p class="text-gray-500 text-sm">{{ dateFormat(transcricao.created_at) }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-end space-x-4">
                                    <div :class="statusColor[transcricao.status] + ' rounded-lg shadow-md px-2 py-1'">
                                        <p>{{ status[transcricao.status] }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Você receberá no... -->
                            <div class="w-full flex items-center justify-start space-x-2">
                                <p class="text-gray-600">Você receberá o resumo por {{ getReceivedAt(transcricao.receive_at) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else>
                    <p class="text-xl font-semibold text-gray-600 w-full text-center">Você ainda não possui resumos de caso...</p>
                    <p class="text-gray-600 w-full text-center">Experimente fazer um teste! Envie um arquivo de áudio para a Aura :)</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
