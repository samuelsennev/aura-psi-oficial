<script setup>
import { ref, computed, onBeforeMount } from 'vue';
import dayjs from 'dayjs'
import axios from 'axios';

const props = defineProps({
    total_entradas: Number,
    total_saidas: Number
})

const month = ref(dayjs().month());
const months = 'Janeiro_Fevereiro_Março_Abril_Maio_Junho_Julho_Agosto_Setembro_Outubro_Novembro_Dezembro'.split('_')
const computedMonth = computed(() => {
    let index = month.value % 12

    if (index < 0){
        index += 12
    }

    return months[index]
})

function valorFormatted(valor){
    const formatador = new Intl.NumberFormat("pt-BR", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    return formatador.format(valor);
}

// onBeforeMount(() => {
//     axios.get(route('api.get.visaoGeral', {start: 1, end: dayjs().date()})).then(response => {
//         console.log(response.data)
//     })
// })
</script>

<template>
    <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-6 sm:space-y-4">
        <p class="w-full text-lg sm:text-base">{{ computedMonth }}:</p>
        <p class="w-full items-center text-center text-3xl font-semibold">R$ {{ valorFormatted(total_entradas - total_saidas) }}</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-6 sm:space-y-4">
            <p class="w-full text-lg sm:text-base">Entrada total:</p>
            <p class="w-full items-center text-center text-3xl text-green-600 font-semibold">R$ {{ valorFormatted(total_entradas) }}</p>
        </div>
        <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-6 sm:space-y-4">
            <p class="w-full text-lg sm:text-base">Despesa total:</p>
            <p class="w-full items-center text-center text-3xl text-red-600 font-semibold">R$ {{ valorFormatted(total_saidas) }}</p>
        </div>
    </div>

    <hr class="my-2">

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-6 sm:space-y-4">
            <p class="w-full text-lg sm:text-base">Pacientes atendidos</p>
            <p class="w-full items-center text-center text-3xl font-semibold">15</p>
        </div>
        <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-6 sm:space-y-4">
            <p class="w-full text-lg sm:text-base">Pacientes novos</p>
            <p class="w-full items-center text-center text-3xl font-semibold">4</p>
        </div>
        <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-6 sm:space-y-4">
            <p class="w-full text-lg sm:text-base">Pacientes que saíram</p>
            <p class="w-full items-center text-center text-3xl font-semibold">0</p>
        </div>
    </div>
</template>
