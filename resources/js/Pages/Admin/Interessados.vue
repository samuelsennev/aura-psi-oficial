<script setup>
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    interessados: Object,
});


</script>

<template>
    <AppLayout title="Interessados">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Interessados
            </h2>
        </template>

        <div class="sm:py-8 py-4 mx-3">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
                <p class="text-gray-600">Interessados</p>
                <div class="relative overflow-x-auto">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr >
                                <th scope="col" class="px-6 py-3">
                                    Nome
                                </th>
                                <th scope="col" class="px-6 py-3">
                                    Telefone
                                </th>
                     
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="interessado in props.interessados" :key="interessado.id" class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <th scope="row"
                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    {{ interessado.nome }}
                                </th>
                                <td class="px-6 py-4">
                                    {{ interessado.phone}}
                                </td>
                    
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

 
    </AppLayout>
</template>
