<script setup>
// import CardSessao from '@/Components/Sessoes/CardSessao.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';

const props = defineProps({
    sessoes: Object
})

function openSessao(id_sessao){

}
</script>

<template>
    <div class="space-y-4 hidden transition duration-300" id="card_sessoes">
        <div class="w-full space-y-4">
            <div class="w-full flex justify-end">
                <AuraRegularButton>
                    <p>Nova Sessão</p>
                </AuraRegularButton>
            </div>
            <div v-for="sessao in sessoes" :key="sessao">
                <div @click="openSessao(sessao.id)" class="w-full bg-gray-200 rounded-xl p-3 hover:bg-gray-300 transition duration-300 cursor-pointer">
                    <div class="w-full flex items-center justify-between">
                        <p class="text-sm">{{ sessao.titulo }}</p>
                        <p class="text-gray-500 text-sm">{{ sessao.data }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
