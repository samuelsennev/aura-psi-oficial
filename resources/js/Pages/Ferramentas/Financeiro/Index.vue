<script setup>
import { onBeforeUnmount, ref, computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import EntradaView from '@/Components/Financeiro/EntradaView.vue'
import SaidaView from '@/Components/Financeiro/SaidaView.vue'
import VisaoGeralView from '@/Components/Financeiro/VisaoGeralView.vue'

const props = defineProps({ entradas: Object, saidas: Object, total_entrada: Number, total_saida: Number, mes_definido: String });
var total_entradas = ref(props.total_entrada)
var total_saidas = ref(props.total_saida)
var mes_definido = ref(props.mes_definido)

const meses = 'Janeiro_Fevereiro_Março_Abril_Maio_Junho_Julho_Agosto_Setembro_Outubro_Novembro_Dezembro'.split('_')
const mesComputado = computed(() => {
    let index = mes_definido.value % 12

    if (index < 0){
        index += 12
    }

    return meses[index - 1]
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

function handleEmit(ev){
    switch (ev.origin) {
        case 'entrada':
            if(ev.date.split('/')[1] == mes_definido.value){
                total_entradas.value += ev.value
            }
            break;

        case 'saida':
            if(ev.date.split('/')[1] == mes_definido.value){
                total_saidas.value += ev.value
            }
            break;
    }
}

function handleDelete(ev){
    switch (ev.origin) {
        case 'entrada':
            if(ev.date.split('/')[1] == mes_definido.value){
                total_entradas.value -= ev.value
            }
            break;

        case 'saida':
            if(ev.date.split('/')[1] == mes_definido.value){
                total_saidas.value -= ev.value
            }
            break;
    }
}

onBeforeUnmount(() => {
    showCard('entradas')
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
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-4">

                <p class="w-full text-center font-bold text-3xl">{{ mesComputado }}</p>

                <div class="w-full grid grid-cols-3 justify-between gap-x-2 pt-2" id="info_buttons">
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
                        <EntradaView
                            :entradas="entradas"
                            @stored="handleEmit"
                            @updated="handleEmit"
                            @deleted="handleDelete"
                        />
                    </div>

                    <!-- Card Saídas -->
                    <div class="space-y-4 hidden transition duration-300" id="card_saidas">
                        <SaidaView
                            :saidas="saidas"
                            @stored="handleEmit"
                            @updated="handleEmit"
                            @deleted="handleDelete"
                        />
                    </div>

                    <!-- Card Visão Geral -->
                    <div class="space-y-4 transition duration-300 hidden" id="card_visao_geral">
                        <VisaoGeralView :total_entradas="total_entradas" :total_saidas="total_saidas"/>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
