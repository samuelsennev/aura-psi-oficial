<script setup>
import { onBeforeUnmount } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue'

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
                Paciente 1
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
                                <p class="w-full font-bold text-lg text-black">Paciente 1</p>
                            </div>
                        </div>

                        <div class="w-full grid grid-cols-3 gap-2 pt-2" id="info_buttons">
                            <button id="button_informacoes" @click="showCard('informacoes')"
                                class="w-full text-white bg-indigo-400 shadow-md rounded-2xl p-2 hover:bg-indigo-500 hover:shadow-none transition duration-300">
                                <p class="w-full text-sm sm:text-md">Informações</p>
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
                            <div class="space-y-4 transition duration-300" id="card_informacoes">
                                <p class="w-full text-lg font-bold text-black">Anamnese</p>

                                <!-- Tópico 1 -->
                                <p class="font-bold text-black">I. IDENTIFICAÇÃO</p>
                                <div class="w-full text-gray-600">
                                    <p><strong>Nome:</strong> Paciente 1</p>
                                    <p><strong>Data de Nascimento:</strong> 12/08/1995</p>
                                    <p><strong>Idade:</strong> 27 anos</p>
                                    <p><strong>Estado Civil:</strong> Solteira</p>
                                    <p><strong>Profissão:</strong> Advogada</p>
                                    <p><strong>Escolaridade:</strong> Superior Completo</p>
                                    <p><strong>Data da Entrevista:</strong> 14/11/2023</p>
                                </div>

                                <!-- Tópico 2 -->
                                <p class="font-bold text-black">II. QUEIXA PRINCIPAL</p>
                                <div class="w-full text-gray-600">
                                    <p>A paciente relata sentir-se ansiosa e deprimida há cerca de 6 meses.
                                        Refere ter dificuldade para dormir, concentrar-se e se sentir motivada.
                                        Afirma que tem pensamentos negativos frequentes e que se sente pessimista em relação ao futuro.
                                    </p>
                                </div>

                                <!-- Tópico 3 -->
                                <p class="font-bold text-black">III. HISTÓRIA DA DOENÇA ATUAL</p>
                                <div class="w-full text-gray-600">
                                    <p>A paciente relata que os sintomas iniciaram após um período de grande estresse no trabalho.
                                        Ela passou a trabalhar longas horas e a ter responsabilidades cada vez maiores.
                                        Começou a ter dificuldade para dormir e se concentrar, e a se sentir cada vez mais ansiosa e desanimada.
                                    </p>
                                </div>

                                <!-- Tópico 4 -->
                                <p class="font-bold text-black">IV. HISTÓRIA PESSOAL</p>
                                <div class="w-full text-gray-600">
                                    <p>A paciente relata ter tido uma infância feliz.
                                        Seus pais são casados e ela tem um irmão mais velho.
                                        Ela sempre foi uma boa aluna e se dedicou aos estudos.
                                    </p>
                                </div>

                                <!-- Tópico 5 -->
                                <p class="font-bold text-black">V. HISTÓRIA FAMILIAR</p>
                                <div class="w-full text-gray-600">
                                    <p>A paciente relata que sua mãe tem histórico de depressão.</p>
                                </div>

                                <!-- Tópico 6 -->
                                <p class="font-bold text-black">VI. EXAME DO ESTADO MENTAL</p>
                                <div class="w-full text-gray-600">
                                    <p>A paciente apresenta-se lúcida, orientada no tempo e no espaço.
                                        Sua afetividade é congruente com o discurso. Seu pensamento é claro e coerente.
                                    </p>
                                </div>

                                <!-- Tópico 7 -->
                                <p class="font-bold text-black">VII. DIAGNÓSTICO</p>
                                <div class="w-full text-gray-600">
                                    <p>Transtorno de Ansiedade Generalizada e Transtorno Depressivo Leve</p>
                                </div>

                                <!-- Tópico 8 -->
                                <p class="font-bold text-black">VIII. PLANO DE TRATAMENTO</p>
                                <div class="w-full text-gray-600">
                                    <p>- Psicoterapia</p>
                                    <p>- Medicação</p>
                                </div>

                                <!-- Tópico 9 -->
                                <p class="font-bold text-black">IX. EVOLUÇÃO</p>
                                <div class="w-full">
                                    <p>A paciente está em acompanhamento psicológico há 3 meses. Apresentou melhora significativa dos sintomas.</p>
                                </div>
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
