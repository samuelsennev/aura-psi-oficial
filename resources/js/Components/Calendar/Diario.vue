<script setup>
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
</script>

<template>
    <div class="w-full space-y-4 bg-white rounded-2xl shadow-md p-3">
        <div class="flex justify-end">
            <AuraRegularButton>
                <p>Adicionar</p>
            </AuraRegularButton>
        </div>
        <div class="w-full flex items-center grid grid-cols-2 gap-2">
            <p class="w-full text-center">08:00 - 08:40</p>
            <div class="w-full bg-gray-200 rounded-2xl p-3">
                Paciente 1
            </div>

            <p class="w-full text-center">09:00 - 09:40</p>
            <div class="w-full bg-gray-200 rounded-2xl p-3">
                Paciente 2
            </div>

            <p class="w-full text-center">10:00 - 10:40</p>
            <div class="w-full bg-gray-200 rounded-2xl p-3">
                Paciente 3
            </div>
        </div>
    </div>
</template>
