<script setup>
// const props = defineProps({
//     entradas: Number,
//     saidas: Number
// })

// function valorFormatted(valor){
//     const formatador = new Intl.NumberFormat("pt-BR", {
//         minimumFractionDigits: 2,
//         maximumFractionDigits: 2,
//     });

//     return formatador.format(valor);
// }
</script>

<template>
    <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-6 sm:space-y-4">
        <p class="w-full text-lg sm:text-base">Total Fevereiro:</p>
        <!-- <p class="w-full items-center text-center text-3xl font-semibold">R$ {{ valorFormatted(entradas - saidas) }}</p> -->
        <p class="w-full items-center text-center text-3xl font-semibold">R$ 100,00</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-6 sm:space-y-4">
            <p class="w-full text-lg sm:text-base">Entrada total:</p>
            <!-- <p class="w-full items-center text-center text-3xl text-green-600 font-semibold">R$ {{ valorFormatted(entradas) }}</p> -->
            <p class="w-full items-center text-center text-3xl text-green-600 font-semibold">R$ 300,00</p>
        </div>
        <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-6 sm:space-y-4">
            <p class="w-full text-lg sm:text-base">Despesa total:</p>
            <!-- <p class="w-full items-center text-center text-3xl text-red-600 font-semibold">R$ {{ valorFormatted(saidas) }}</p> -->
            <p class="w-full items-center text-center text-3xl text-red-600 font-semibold">R$ 200,00</p>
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
