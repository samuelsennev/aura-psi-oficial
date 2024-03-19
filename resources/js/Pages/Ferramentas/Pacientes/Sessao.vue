<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';

const props = defineProps({
    id_paciente: Number
})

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
            button.classList.remove('bg-indigo-400', 'shadow-md', 'hover:shadow-none')
            button.classList.replace('hover:bg-indigo-500', 'hover:bg-gray-200')
        } else if(card.id == 'card_'+card_name){
            setTimeout(() => {
                card.classList.remove('hidden')
            }, 300)

            button.classList.replace('text-gray-500', 'text-white')
            button.classList.add('bg-indigo-400', 'shadow-md', 'hover:shadow-none')
            button.classList.replace('hover:bg-gray-200', 'hover:bg-indigo-500')
        } else {
            card.classList.add('hidden')
            button.classList.replace('text-white', 'text-gray-500')
            button.classList.remove('text-white', 'bg-indigo-400', 'shadow-md', 'hover:shadow-none')
            button.classList.replace('hover:bg-indigo-500', 'hover:bg-gray-200')
        }
    }
}
</script>

<template>
    <AppLayout title="Sessão 1">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Sessão 1
            </h2>
        </template>

        <div class="sm:py-8 py-4 mx-3">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
                <div class="p-3 space-y-4">
                    <div class="flex justify-between">
                        <Link :href="route('web.paciente', id_paciente)"
                            class="bg-gray-200 rounded-full p-1 text-gray-500 sm:mt-0 hover:bg-gray-400 transition duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </Link>
                    </div>

                    <!-- Botôes dos cards -->
                    <div class="w-full grid grid-cols-2 gap-2 pt-2" id="info_buttons">
                        <button id="button_informacoes" @click="showCard('prontuario')"
                            class="w-full text-white bg-indigo-400 shadow-md rounded-2xl p-2 hover:bg-indigo-500 hover:shadow-none transition duration-300">
                            <p class="w-full text-sm sm:text-md">Prontuário</p>
                        </button>
                        <button id="button_anotacoes" @click="showCard('anotacoes')"
                            class="w-full rounded-2xl text-gray-500 p-2 hover:bg-gray-200 transition duration-300">
                            <p class="w-full text-sm sm:text-md">Anotações</p>
                        </button>
                    </div>

                    <!-- Cards -->
                    <div class="w-full flex flex-col" id="cards">
                        <div class="space-y-4 bg-white p-3 rounded-2xl shadow-md transition duration-300" id="card_prontuario">
                            <div class="w-full flex justify-end">
                                <AuraRegularButton @click="showForm('prontuario')" id="botao_abrir_anotacoes">
                                    <p>Adicionar Prontuário</p>
                                </AuraRegularButton>
                            </div>
                        </div>
                        <div class="space-y-4 hidden bg-white p-3 rounded-2xl shadow-md transition duration-300" id="card_anotacoes">
                            <div class="w-full flex justify-end">
                                <AuraRegularButton @click="showForm('anotacoes')" id="botao_abrir_anotacoes">
                                    <p>Adicionar Anotação</p>
                                </AuraRegularButton>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
