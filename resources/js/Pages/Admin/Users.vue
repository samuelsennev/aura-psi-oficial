<script setup>
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    users: Object,
});

const dateFormat = (date) => {
    // Format date to 'dd/mm/yyyy hh:mm'
    const d = new Date(date);
    const day = d.getDate().toString().padStart(2, '0');
    const month = (d.getMonth() + 1).toString().padStart(2, '0');

    return `${day}/${month}/${d.getFullYear()} ${d.getHours()}:${d.getMinutes()}`;
};
</script>

<template>
    <AppLayout title="Usuários">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Usuarios
            </h2>
        </template>

        <div class="sm:py-8 py-4 mx-3">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
                <p class="text-gray-600">Todos os usuários com acesso</p>
                <div v-for="user in users" :key="user.id" class="w-full bg-white rounded-2xl shadow-md p-4 space-y-4">
                    <div class="w-full flex items-center justify-between">
                        <div class="flex items-center justify-start space-x-4">
                            <img src="../../../../public/icons/default_no_gender.jpg" alt="user" class="w-12 h-12 rounded-lg">
                            <div class="">
                                <p>{{ user.nome }}</p>
                                <p class="text-gray-500 text-sm">{{ dateFormat(user.created_at) }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="content">
                        <!-- User info -->
                        <p>{{ user.email }}</p>
                        <p>{{ user.celular }}</p>
                        <p>Uploads: {{ user.audio_uploads.length }}</p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
