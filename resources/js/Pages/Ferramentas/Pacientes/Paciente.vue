<script setup>
import { onBeforeUnmount } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue'

const pageProps = defineProps({
    paciente: Object
});

const prontuarios = [
    {titulo: 'Prontuário 1', data: '12/02/2024'},
    {titulo: 'Prontuário 2', data: '19/03/2024'},
    {titulo: 'Prontuário 3', data: '26/03/2024'},
    {titulo: 'Prontuário 4', data: '03/03/2024'},
    {titulo: 'Prontuário 5', data: '12/02/2024'},
    {titulo: 'Prontuário 6', data: '19/03/2024'},
    {titulo: 'Prontuário 7', data: '26/03/2024'},
    {titulo: 'Prontuário 8', data: '03/03/2024'},
    {titulo: 'Prontuário 1', data: '12/02/2024'},
    {titulo: 'Prontuário 2', data: '19/03/2024'},
    {titulo: 'Prontuário 3', data: '26/03/2024'},
    {titulo: 'Prontuário 4', data: '03/03/2024'},
    {titulo: 'Prontuário 5', data: '12/02/2024'},
    {titulo: 'Prontuário 6', data: '19/03/2024'},
    {titulo: 'Prontuário 7', data: '26/03/2024'},
    {titulo: 'Prontuário 8', data: '03/03/2024'},
]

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
    showCard('informacoes')
})
</script>

<template>
    <AppLayout title="Paciente">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ pageProps.paciente.nome }}
            </h2>
        </template>

        <div class="sm:py-8 py-4">
            <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
                <div class="p-3 space-y-4">
                    <div class="flex justify-between">
                        <Link :href="route('web.pacientes')"
                            class="bg-gray-200 rounded-full p-1 text-gray-500 sm:mt-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                            </svg>
                        </Link>
                    </div>
                    <div class="w-full p-6 bg-white rounded-2xl shadow-md space-y-6 transition duration-300">
                        <div class="w-full flex inline-block items-center justify-start space-x-4">
                            <img src="../../../../../public/storage/default_no_gender.jpg"
                                alt="users"
                                class="h-20 w-20 rounded-lg inline-block object-cover flex-shrink-0">
                            <div class="w-full">
                                <p class="w-full font-bold text-lg text-black">{{ pageProps.paciente.nome }}</p>
                            </div>
                        </div>

                        <div class="w-full grid grid-cols-3 gap-2 pt-2" id="info_buttons">
                            <button id="button_informacoes" @click="showCard('resumo')"
                                class="w-full text-white bg-indigo-400 shadow-md rounded-2xl p-2 hover:bg-indigo-500 hover:shadow-none transition duration-300">
                                <p class="w-full text-sm sm:text-md">Resumo</p>
                            </button>
                            <button id="button_prontuarios" @click="showCard('prontuarios')"
                                class="w-full rounded-2xl text-gray-500 p-2 hover:bg-gray-200 transition duration-300">
                                <p class="w-full text-sm sm:text-md">Prontuários</p>
                            </button>
                            <button id="button_anotacoes" @click="showCard('anotacoes')"
                                class="w-full rounded-2xl text-gray-500 p-2 hover:bg-gray-200 transition duration-300">
                                <p class="w-full text-sm sm:text-md">Anotações</p>
                            </button>
                        </div>

                        <div class="w-full flex flex-col" id="cards">
                            <!-- Informações -->
                            <div class="space-y-4 transition duration-300 mx-1" id="card_resumo">
                                <p class="w-full text-lg font-bold text-black">Resumo do caso</p>
                                <!-- <p>
                                    G, sexo masculino, 19 anos, com diagnóstico de esquizofrenia e deficiência
                                    cognitiva moderada. Mora em bairro de alta vulnerabilidade no território oeste de
                                    Londrina/PR. Mora com a mãe L, 42 anos, diagnosticada com deficiência cognitiva
                                    moderada, com o irmão A, 17 anos, com diagnostico de esquizofrenia e deficiência
                                    cognitiva moderada e com a irmã GI, 14 anos, sem diagnóstico, apenas com dificuldade
                                    escolar. A única renda da família é o BPC- benefício de prestação continuada no valor de
                                    1 salário-mínimo de G.
                                </p>
                                <p>
                                    O pai dos três adolescentes abandou a família há 4 anos, mudou-se para a casa de
                                    uma mulher que mantinha uma relação extra conjugal. Não visita os filhos, não paga
                                    pensão. Anteriormente, quando ele morava com os filhos e esposa, praticava estupro
                                    marital com L, como na casa só havia 1 cômodo, era no mesmo espaço que os 3 filhos.
                                </p>
                                <p>
                                    G frequenta o COL- Colégio Ocupacional de Londrina junto com seu irmão A,
                                    porém, com frequência sofre violência física no ônibus ou na rua, porque fica olhando
                                    fixo para as pessoas e falando frases “desconexas”, situação que acaba desencadeando
                                    brigas e violências. No território G está jurado de morte, pois, em seus momentos de
                                    explosão entra na casa dos vizinhos, quebra móveis, espelhos e já soltou passarinhos das
                                    gaiolas, essa situação é gravíssima, pois, há risco real de morte.
                                </p>
                                <p>
                                    G está atualmente fazendo uso de álcool e outras drogas, pois, pessoas do território
                                    acabam fornecendo para ele gratuitamente, para “tirar um barato”. O uso dessas drogas
                                    associado aos medicamentos torna tudo mais nebuloso, pois, verificou-se que ele está
                                    agindo de forma violenta com a família, quebrou janelas de sua casa, quebrou o “muro”
                                    da casa feito de pequenos restos de madeira, também tenta espiar a irmã tomar banho
                                    pelas frestas das portas ou janelas.
                                </p>
                                <p>
                                    G tem um longo histórico de internações em hospitais psiquiátricos de Londrina e
                                    região, sempre fica em torno de 3 meses e recebe alta, geralmente os próprios vizinhos
                                    ligam para o SAMU e solicitam a internação. Certa vez, durante a internação G foi
                                    estuprado por um senhor com HIV, G teve que fazer uso dos medicamentos
                                    disponibilizados pela saúde para esses casos. Em outra ocasião G perdeu alguns dentes
                                    dentro do hospital, segundo funcionários ele se envolveu em uma briga com outro interno
                                    e não conseguiram separar a tempo.
                                </p>
                                <p>
                                    L se mostra muito protetiva com todos os filhos, porém, não tem tempo de se
                                    cuidar, sempre está com problemas de saúde e muito vulnerável emocionalmente, sente-
                                    se sobrecarregada e triste.
                                </p> -->
                            </div>

                            <!-- Prontuários -->
                            <div class="space-y-4 hidden transition duration-300" id="card_prontuarios">
                                <div class="w-full space-y-4">
                                    <div class="w-full flex justify-end">
                                        <AuraRegularButton>
                                            <p>Novo Prontuário</p>
                                        </AuraRegularButton>
                                    </div>
                                    <div v-for="prontuario in prontuarios" :key="prontuario" class="w-full bg-gray-200 rounded-xl p-3">
                                        <div class="w-full flex items-center justify-between">
                                            <p class="text-sm">{{ prontuario.titulo }}</p>
                                            <p class="text-gray-500 text-sm">{{ prontuario.data }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Anotações -->
                            <div class="space-y-4 hidden transition duration-300" id="card_anotacoes">
                                <div class="w-full flex justify-end">
                                    <AuraRegularButton>
                                        <p>Nova Anotação</p>
                                    </AuraRegularButton>
                                </div>
                                <p class="font-bold text-black">Insights e Práticas para o Tratamento de Paciente 1</p>

                                <!-- Tópico 1 -->
                                <p class="font-bold text-black">1. Insights:</p>
                                <div class="w-full">
                                    <p class="text-gray-600">A ansiedade e a depressão de Ana Clara estão relacionadas ao estresse no trabalho.
                                        Ela tem dificuldade em lidar com o estresse e isso impacta negativamente sua saúde mental.
                                        Ela precisa aprender estratégias para manejar o estresse e promover seu bem-estar.
                                    </p>
                                </div>

                                <!-- Tópico 2 -->
                                <p class="font-bold text-black">2. Práticas e Exercícios Mentais:</p>
                                <div class="w-full">
                                    <ul class="list-inside list-disc mx-1">
                                        <li class="text-md text-gray-600">Técnicas de Relaxamento: Respiração diafragmática, meditação, yoga.</li>
                                        <li class="text-md text-gray-600">Terapia Cognitivo-Comportamental (TCC): Identificação e modificação de pensamentos negativos, reestruturação cognitiva.</li>
                                        <li class="text-md text-gray-600">Mindfulness: Consciência plena do momento presente, atenção aos pensamentos e sentimentos sem julgamento.</li>
                                        <li class="text-md text-gray-600">Terapia de Exposição: Exposição gradual a situações que causam ansiedade, de forma controlada e segura.</li>
                                        <li class="text-md text-gray-600">Atividade Física: Prática regular de exercícios físicos para reduzir o estresse e melhorar o humor.</li>
                                    </ul>
                                </div>

                                <!-- Tópico 3 -->
                                <p class="font-bold text-black">3. Anotações Gerais:</p>
                                <div class="w-full">
                                    <p class="text-gray-600">Ana Clara é uma paciente inteligente e motivada.
                                        Ela tem um bom relacionamento com seus familiares e amigos.
                                        Ela está disposta a trabalhar para melhorar sua saúde mental.</p>
                                </div>
                                <!-- <div class="w-full">
                                    <p class="w-full text-lg font-bold text-black">Público-alvo</p>
                                    <ul class="list-inside list-disc mx-1">
                                        <li class="text-md text-gray-500">Adultos</li>
                                        <li class="text-md text-gray-500">Adolescentes</li>
                                        <li class="text-md text-gray-500">Famílias</li>
                                        <li class="text-md text-gray-500">Casais</li>
                                    </ul>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
