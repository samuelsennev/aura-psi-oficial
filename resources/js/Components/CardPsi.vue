<script setup>
import { router } from '@inertiajs/vue3'

const { psy } = defineProps(['psy']);

function getPsy(route) {
    return router.visit(route)
}
</script>

<template>
    <div v-on:click="getPsy(route('web.getPsi', {id: psy.id}))" class="w-full p-3 bg-white shadow-md rounded-xl hover:shadow-none hover:cursor-pointer transition duration-200">
        <div class="w-full flex items-center">
            <img src="../../../public/storage/default_no_gender.jpg" alt="users" class="h-12 w-12 rounded-full inline-block object-cover flex-shrink-0">
            <div class="w-full flex flex-col mx-2">
                <div class="flex flex-row items-center justify-between">
                    <!-- Nome -->
                    <p class="font-bold text-md text-black">{{ psy.name }}</p>

                    <!-- Approach -->
                    <div class="flex flex-row items-center space-x-1">
                        <p class="text-sm text-gray-500">{{ psy.approach }}</p>
                    </div>
                </div>

                <!-- Descrição -->
                <span class="text-sm text-gray-500">{{ psy.service_description }}</span>
            </div>
        </div>
    </div>
</template>
