<script setup>
import { onBeforeUnmount } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue'
// import { Head, Link } from '@inertiajs/vue3';

const entradas = [
    {paciente: 'Paciente 1', valor: 150, data: '12/02/2024', status: 1},
    {paciente: 'Paciente 2', valor: 150, data: '19/03/2024', status: 1},
    {paciente: 'Paciente 3', valor: 150, data: '26/03/2024', status: 0},
    {paciente: 'Paciente 4', valor: 150, data: '03/03/2024', status: 0},
    {paciente: 'Paciente 5', valor: 150, data: '12/02/2024', status: 0},
    {paciente: 'Paciente 6', valor: 150, data: '19/03/2024', status: 1},
    {paciente: 'Paciente 7', valor: 150, data: '26/03/2024', status: 0},
    {paciente: 'Paciente 8', valor: 150, data: '03/03/2024', status: 1},
    {paciente: 'Paciente 1', valor: 150, data: '12/02/2024', status: 0},
    {paciente: 'Paciente 2', valor: 150, data: '19/03/2024', status: 1},
    {paciente: 'Paciente 3', valor: 150, data: '26/03/2024', status: 1},
    {paciente: 'Paciente 4', valor: 150, data: '03/03/2024', status: 0},
    {paciente: 'Paciente 5', valor: 150, data: '12/02/2024', status: 1},
    {paciente: 'Paciente 6', valor: 150, data: '19/03/2024', status: 1},
    {paciente: 'Paciente 7', valor: 150, data: '26/03/2024', status: 1},
    {paciente: 'Paciente 8', valor: 150, data: '03/03/2024', status: 1},
]

const saidas = [
    {titulo: 'Saida 1', data: '12/02/2024', valor: 150, status: 1},
    {titulo: 'Saida 2', data: '19/03/2024', valor: 150, status: 1},
    {titulo: 'Saida 3', data: '26/03/2024', valor: 150, status: 0},
    {titulo: 'Saida 4', data: '03/03/2024', valor: 150, status: 1},
    {titulo: 'Saida 5', data: '12/02/2024', valor: 150, status: 0},
    {titulo: 'Saida 6', data: '19/03/2024', valor: 150, status: 1},
    {titulo: 'Saida 7', data: '26/03/2024', valor: 150, status: 1},
    {titulo: 'Saida 8', data: '03/03/2024', valor: 150, status: 1},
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
    <AppLayout title="Financeiro">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Controle Financeiro
            </h2>
        </template>

        <div class="sm:py-8 py-4 mx-3">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
                <div class="w-full grid grid-cols-3 justify-between gap-x-2 sm:gap-x-12 pt-2" id="info_buttons">
                    <button id="button_informacoes" @click="showCard('entradas')"
                        class="w-full text-white bg-indigo-400 shadow-md rounded-2xl p-2 hover:bg-indigo-500 hover:shadow-none transition duration-300">
                        <p class="w-full text-md sm:text-md">Entradas</p>
                    </button>
                    <button id="button_prontuarios" @click="showCard('saidas')"
                        class="w-full mx-auto rounded-2xl text-gray-500 p-2 hover:bg-gray-200 transition duration-300">
                        <p class="w-full text-md sm:text-md">Saídas</p>
                    </button>
                    <button id="button_anotacoes" @click="showCard('visao_geral')"
                        class="w-full rounded-2xl text-gray-500 p-2 hover:bg-gray-200 transition duration-300">
                        <p class="w-full text-md sm:text-md">Visão Geral</p>
                    </button>
                </div>

                <div class="w-full flex flex-col" id="cards">
                    <!-- Card Entradas -->
                    <div class="space-y-4 transition duration-300" id="card_entradas">
                        <div class="w-full bg-white rounded-2xl shadow-md p-3 space-y-3">
                            <div class="flex justify-end space-x-2">
                                <AuraRegularButton>
                                    <p>Adicionar Entrada</p>
                                </AuraRegularButton>
                                <AuraRegularButton>
                                    <p>Extrato</p>
                                </AuraRegularButton>
                            </div>
                            <div class="w-full">
                                <table class="w-full table-auto">
                                    <thead class="border-y h-10">
                                        <tr>
                                            <th>Paciente</th>
                                            <th>Valor</th>
                                            <th>Data</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="entrada in entradas" :key="entrada" class="mb-6">
                                            <td class="text-xs sm:text-base text-center text-gray-500">{{ entrada.paciente }}</td>
                                            <td class="text-xs sm:text-base text-center text-gray-500">R$ {{ entrada.valor }},00</td>
                                            <td class="text-xs sm:text-base text-center text-gray-500">{{ entrada.data }}</td>
                                            <td class="text-xs sm:text-base text-center text-gray-500">
                                                <p :class="{'p-2 mx-auto text-green-400 font-semibold': entrada.status == 1, 'p-2 mx-auto text-red-400 font-semibold': entrada.status == 0}">
                                                    {{ entrada.status == 1? 'pago' : 'pendente' }}
                                                </p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Card Saídas -->
                    <div class="space-y-4 hidden transition duration-300" id="card_saidas">
                        <div class="w-full bg-white rounded-2xl shadow-md p-3 space-y-3">
                            <div class="flex justify-end space-x-2">
                                <AuraRegularButton>
                                    <p>Adicionar Saída</p>
                                </AuraRegularButton>
                                <AuraRegularButton>
                                    <p>Extrato</p>
                                </AuraRegularButton>
                            </div>
                            <div class="w-full">
                                <table class="w-full table-auto">
                                    <thead class="border-y h-10">
                                        <tr>
                                            <th>Título</th>
                                            <th>Data</th>
                                            <th>Valor</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="saida in saidas" :key="saida" class="mb-6">
                                            <td class="text-xs sm:text-base text-center text-gray-500">{{ saida.titulo }}</td>
                                            <td class="text-xs sm:text-base text-center text-gray-500">{{ saida.data }}</td>
                                            <td class="text-xs sm:text-base text-center text-gray-500">R$ {{ saida.valor }},00</td>
                                            <td class="text-xs sm:text-base text-center text-gray-500">
                                                <p :class="{'p-2 mx-auto text-green-400 font-semibold': saida.status == 1, 'p-2 mx-auto text-red-400 font-semibold': saida.status == 0}">
                                                    {{ saida.status == 1? 'pago' : 'pendente' }}
                                                </p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Card Visão Geral -->
                    <div class="space-y-4 hidden transition duration-300" id="card_visao_geral">
                        <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-6 sm:space-y-4">
                            <p class="w-full text-lg sm:text-xl">Total Fevereiro:</p>
                            <p class="w-full items-center text-center text-3xl font-semibold">R$ 5.473,80</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-6 sm:space-y-4">
                                <p class="w-full text-lg sm:text-xl">Entrada total:</p>
                                <p class="w-full items-center text-center text-3xl text-green-600 font-semibold">R$ 6.684,00</p>
                            </div>
                            <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-6 sm:space-y-4">
                                <p class="w-full text-lg sm:text-xl">Despesa total:</p>
                                <p class="w-full items-center text-center text-3xl text-red-600 font-semibold">R$ 1210,20</p>
                            </div>
                        </div>

                        <hr class="my-2">

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-6 sm:space-y-4">
                                <p class="w-full text-lg sm:text-xl">Pacientes atendidos</p>
                                <p class="w-full items-center text-center text-3xl font-semibold">15</p>
                            </div>
                            <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-6 sm:space-y-4">
                                <p class="w-full text-lg sm:text-xl">Pacientes novos</p>
                                <p class="w-full items-center text-center text-3xl font-semibold">4</p>
                            </div>
                            <div class="w-full bg-white rounded-2xl shadow-md p-4 space-y-6 sm:space-y-4">
                                <p class="w-full text-lg sm:text-xl">Pacientes que saíram</p>
                                <p class="w-full items-center text-center text-3xl font-semibold">0</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
