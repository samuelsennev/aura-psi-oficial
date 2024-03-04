<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { defineAsyncComponent } from 'vue'

const Calendar = defineAsyncComponent(() => import('@/Components/Calendar/Index.vue'))
const Week = defineAsyncComponent(() => import('@/Components/Calendar/Week.vue'))

</script>

<template>
    <AppLayout title="Agenda">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Agenda
            </h2>
        </template>

        <div class="sm:py-8 py-4 sm:mx-0 mx-3">
            <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">
                <!-- <Calendar class="w-full"/> -->
                <Week />
            </div>
        </div>
    </AppLayout>
</template>
