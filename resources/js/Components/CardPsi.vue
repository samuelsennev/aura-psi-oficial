<script setup>
function clicked() {
    alert("você clicou no card do psi")
}
</script>

<template>
    <div v-on:click="clicked" class="w-full bg-white shadow-md rounded-xl p-3 hover:shadow-none hover:cursor-pointer transition duration-200">
        <div class="w-full flex items-center">
            <img src="../../../public/storage/default_no_gender.jpg" alt="users" class="h-16 w-16 rounded-full inline-block object-cover flex-shrink-0">
            <div class="w-full flex flex-col mx-2">
                <p class="font-bold text-md text-black">Fulana</p>
                <span class="text-sm text-gray-500 mb-1">(Descrição da metodologia)</span>
                <div class="w-full flex items-center grid grid-cols-2">
                    <!-- Avaliação -->
                    <div class="flex flex-row space-x-2">
                        <div class="bg-blue-500 rounded-full w-4 h-4"></div>
                        <div class="bg-blue-500 rounded-full w-4 h-4"></div>
                        <div class="bg-blue-500 rounded-full w-4 h-4"></div>
                        <div class="bg-gray-200 rounded-full w-4 h-4"></div>
                        <div class="bg-gray-200 rounded-full w-4 h-4"></div>
                    </div>
                    <div >
                        <p class="text-md text-gray-500 text-right">R$ XXX,XX</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
