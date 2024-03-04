<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { onBeforeUnmount } from 'vue';

const { psy } = defineProps({psy: Object});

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

onBeforeUnmount(() => {
    showCard('sobre_mim_' + psy.id)
})
</script>

<template>
    <Head :title="psy.name" />

    <div class="relative flex justify-center items-center min-h-screen bg-gray-100" id="component_root">
        <div class="max-w-2xl w-full">
            <div class="mx-2 p-3 space-y-4">
                <div class="flex justify-between">
                    <Link :href="route('web.home')"
                        class="bg-gray-200 rounded-full p-1 text-gray-500 sm:mt-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                    </Link>
                </div>
                <div class="w-full p-6 bg-white rounded-2xl shadow-md space-y-6 transition duration-300">
                    <div class="w-full flex inline-block items-center justify-start space-x-4">
                        <img src="../../../public/storage/default_no_gender.jpg"
                            alt="users"
                            class="h-20 w-20 rounded-lg inline-block object-cover flex-shrink-0">
                        <div class="w-full">
                            <p class="w-full font-bold text-lg text-black">{{ psy.name }}</p>
                            <p class="w-full text-sm text-gray-500">CRP: {{ psy.crp }}</p>
                            <p class="w-full text-sm text-gray-500">{{ psy.approach }}</p>
                        </div>
                    </div>

                    <!-- Carrossel botões -->
                    <div class="w-full grid grid-cols-3 gap-2 pt-2" id="info_buttons">
                        <button @click="showCard('sobre_mim_' + psy.id)" id="button_sobre_mim"
                            class="w-full text-white bg-indigo-400 shadow-md rounded-2xl p-2 hover:bg-indigo-500 hover:shadow-none transition duration-300">
                            <p class="w-full text-sm sm:text-md">Sobre mim</p>
                        </button>
                        <button @click="showCard('metodologia_' + psy.id)" id="button_metodologia"
                            class="w-full rounded-2xl text-gray-500 p-2 hover:bg-gray-200 transition duration-300">
                            <p class="w-full text-sm sm:text-md">Metodologia</p>
                        </button>
                        <button @click="showCard('sessoes_' + psy.id)" id="button_sessoes"
                            class="w-full rounded-2xl text-gray-500 p-2 hover:bg-gray-200 transition duration-300">
                            <p class="w-full text-sm sm:text-md">Sessões</p>
                        </button>
                    </div>

                    <div class="w-full flex flex-col" id="cards">
                        <!-- Sobre mim -->
                        <div class="space-y-4 transition duration-300" :id="'card_sobre_mim_' + psy.id">
                            <!-- Formações -->
                            <div class="w-full">
                                <p class="w-full text-lg font-bold text-black">Formações</p>
                                <ul class="list-inside list-disc mx-1">
                                    <li class="text-md text-gray-500">Graduada em Psicologia pela Universidade Federal do Paraná (UFPR)</li>
                                    <li class="text-md text-gray-500">Especialista em Terapia Cognitivo-Comportamental (TCC) pelo Instituto Beck</li>
                                </ul>
                            </div>

                            <!-- Experiência profissional -->
                            <div class="w-full">
                                <p class="w-full text-lg font-bold text-black">Experiência profissional</p>
                                <ul class="list-inside list-disc mx-1">
                                    <li class="text-md text-gray-500">5 anos de experiência clínica com adultos, adolescentes e famílias</li>
                                    <li class="text-md text-gray-500">Atendimento em consultório particular e em instituições de ensino</li>
                                </ul>
                            </div>

                            <!-- Especialidades -->
                            <div class="w-full">
                                <p class="w-full text-lg font-bold text-black">Especialidades</p>
                                <ul class="list-inside list-disc mx-1">
                                    <li class="text-md text-gray-500">Terapia individual</li>
                                    <li class="text-md text-gray-500">Terapia familiar</li>
                                    <li class="text-md text-gray-500">Terapia de casal</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Sessões -->
                        <div class="space-y-4 hidden transition duration-300" :id="'card_metodologia_' + psy.id">
                            <!-- Público-alvo -->
                            <div class="w-full">
                                <p class="w-full text-lg font-bold text-black">Público-alvo</p>
                                <ul class="list-inside list-disc mx-1">
                                    <li class="text-md text-gray-500">Adultos</li>
                                    <li class="text-md text-gray-500">Adolescentes</li>
                                    <li class="text-md text-gray-500">Famílias</li>
                                    <li class="text-md text-gray-500">Casais</li>
                                </ul>
                            </div>

                                <!-- Local de atendimento -->
                            <div class="w-full">
                                <p class="w-full text-lg font-bold text-black">Local de atendimento</p>
                                <ul class="list-inside list-disc mx-1">
                                    <li class="text-md text-gray-500">Consultório particular: Rua X, número XX, Bairro XX, Cidade XX</li>
                                    <li class="text-md text-gray-500">Atendimento online</li>
                                </ul>
                            </div>
                        </div>

                        <div class="space-y-4 hidden transition duration-300" :id="'card_sessoes_' + psy.id">
                            <!-- Público-alvo -->
                            <div class="w-full">
                                <p class="w-full text-lg font-bold text-black">Público-alvo</p>
                                <ul class="list-inside list-disc mx-1">
                                    <li class="text-md text-gray-500">Adultos</li>
                                    <li class="text-md text-gray-500">Adolescentes</li>
                                    <li class="text-md text-gray-500">Famílias</li>
                                    <li class="text-md text-gray-500">Casais</li>
                                </ul>
                            </div>

                                <!-- Local de atendimento -->
                            <div class="w-full">
                                <p class="w-full text-lg font-bold text-black">Local de atendimento</p>
                                <ul class="list-inside list-disc mx-1">
                                    <li class="text-md text-gray-500">Consultório particular: Rua X, número XX, Bairro XX, Cidade XX</li>
                                    <li class="text-md text-gray-500">Atendimento online</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
