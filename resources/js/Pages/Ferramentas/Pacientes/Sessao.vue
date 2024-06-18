<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import AnotacaoView from '@/Components/Pacientes/Sessoes/AnotacoesSessao/AnotacaoView.vue';
import DetalhesView from '@/Components/Pacientes/Sessoes/DetalhesSessao/DetalhesView.vue';

const props = defineProps({
    id_paciente: String,
    sessao: Object,
})

let loaded_sessao = ref(props.sessao)

const dateFormat = (date) => {
    return new Date(date).toLocaleDateString('pt-BR', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    })
}

// General Functions
function showCard(card_name){
    const cards = document.getElementById('cards').children
    const buttons = document.getElementById('info_buttons').children

    for (let index = 0; index < cards.length; index++) {
        const card = cards[index];
        const button = buttons[index];
        var current_showing = null

        if(!card.classList.contains('hidden')){
            current_showing = card

            card.classList.add('opacity-0')

            setTimeout(() => {
                card.classList.remove('opacity-0')
                card.classList.add('hidden')
            }, 300)

            button.classList.replace('text-white', 'text-gray-500')
            button.classList.remove('bg-aura', 'shadow-md', 'hover:shadow-none')
            button.classList.replace('hover:bg-indigo-400', 'hover:bg-gray-200')
        } else if(card.id == 'card_'+card_name){
            setTimeout(() => {
                card.classList.remove('hidden')
            }, 300)

            button.classList.replace('text-gray-500', 'text-white')
            button.classList.add('bg-aura', 'shadow-md', 'hover:shadow-none')
            button.classList.replace('hover:bg-gray-200', 'hover:bg-indigo-400')
        } else {
            card.classList.add('hidden')
            button.classList.replace('text-white', 'text-gray-500')
            button.classList.remove('text-white', 'bg-aura', 'shadow-md', 'hover:shadow-none')
            button.classList.replace('hover:bg-indigo-400', 'hover:bg-gray-200')
        }
    }
}

function handleSessaoUpdated(sessao){
    loaded_sessao.value = sessao
}
</script>

<template>
    <AppLayout :title="loaded_sessao.titulo">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ loaded_sessao.titulo }}
            </h2>
        </template>

        <div class="sm:py-8 py-4">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
                <div class="p-3 space-y-2">
                    <div class="flex justify-between">
                        <Link :href="route('web.paciente', id_paciente)"
                            class="bg-gray-200 rounded-full p-1 text-gray-500 sm:mt-0 hover:bg-gray-400 transition duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </Link>
                    </div>
                    <div class="space-y-4 bg-white p-3 rounded-2xl shadow-md transition duration-300">
                        <div>
                            <p class="w-full text-center font-bold text-lg">{{ loaded_sessao.titulo }}</p>
                            <p class="w-full text-center text-sm text-gray-500">Criada em {{ dateFormat(loaded_sessao.created_at) }}</p>
                        </div>

                        <!-- Botôes dos cards -->
                        <div class="w-full grid grid-cols-2 gap-2 p-3" id="info_buttons">
                            <button id="button_anotacoes" @click="showCard('anotacoes')"
                                class="w-full text-white bg-aura shadow-md rounded-2xl p-2 hover:bg-indigo-400 hover:shadow-none transition duration-300">
                                <p class="w-full text-sm sm:text-md">Anotações</p>
                            </button>
                            <button id="button_detalhes" @click="showCard('detalhes')"
                                class="w-full rounded-2xl text-gray-500 p-2 hover:bg-gray-200 transition duration-300">
                                <p class="w-full text-sm sm:text-md">Detalhes</p>
                            </button>
                        </div>

                        <div class="w-full flex flex-col px-3" id="cards">
                            <AnotacaoView class="transition duration-300" id="card_anotacoes" :id_sessao="sessao.id" :anotacoes="sessao.anotacoes"/>

                            <DetalhesView class="transition duration-300" id="card_detalhes" @updated="handleSessaoUpdated" :id_paciente="id_paciente" :sessao="loaded_sessao"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
