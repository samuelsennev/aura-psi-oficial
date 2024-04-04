<script setup>
import { onBeforeUnmount, ref, computed, onUpdated } from 'vue';
import { useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import EntradaView from '@/Components/Financeiro/EntradaView.vue';
import SaidaView from '@/Components/Financeiro/SaidaView.vue';
import VisaoGeralView from '@/Components/Financeiro/VisaoGeralView.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue';
import dayjs from 'dayjs';
import axios from 'axios';

const props = defineProps({
    entradas: Object,
    saidas: Object,
    total_entrada: Number,
    total_saida: Number,
    intervalo_datas: Array,
    intervalo_dias: Array
});

let loaded_entradas = ref(Object.values(props.entradas))
let loaded_saidas = ref(Object.values(props.saidas))
var total_entradas = ref(props.total_entrada)
var total_saidas = ref(props.total_saida)
var intervalo_definido = ref(props.intervalo_datas)
var dias_do_intervalo = ref(props.intervalo_dias)

let filtered_entradas = ref([])
let filtered_saidas = ref([])
var show_filtered = ref(false)

const formFiltroData = useForm({
    data_inicial: intervalo_definido.value[0],
    data_final: intervalo_definido.value[1],
    processing: false
})

const mesComputado = computed(() => {
    var month = dayjs().month() + 1

    if(month < 10){
        month = '0' + month.toString()
        return month
    }

    return month
})

const anoComputado = computed(() => {
    return dayjs().year().toString().split('20')[1]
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

function estaContidoNoIntervalo(date){
    const splitted_date = date.split('/')
    const ev_day = Number(splitted_date[0])
    const ev_month = splitted_date[1]
    const ev_year = splitted_date[2].split('20')[1]

    // Mês e ano batem? Se sim, o dia está entre 1 e hoje?
    if(dias_do_intervalo.value.indexOf(ev_day) > -1 & ev_month == mesComputado.value & ev_year == anoComputado.value){
        return true
    }

    return false
}

const filtrarRegistros = () => {
    formFiltroData.processing = true

    const data_inicial = formFiltroData.data_inicial.split('/')
    var mask_inicial = data_inicial[0] + '-' + data_inicial[1] + '-' + data_inicial[2]

    const data_final = formFiltroData.data_final.split('/')
    var mask_final = data_final[0] + '-' + data_final[1] + '-' + data_final[2]

    axios.get(route('api.financeiro.filtrarRegistros', {
        data_inicial: mask_inicial,
        data_final: mask_final,
    })).then(response => {
        const entradas_pos_filtro = response.data.entradas_filtradas
        const saidas_pos_filtro = response.data.saidas_filtradas

        filtered_entradas.value = Object.values(entradas_pos_filtro)
        filtered_saidas.value = Object.values(saidas_pos_filtro)
        show_filtered.value = true

        var total_entradas_pos_filtro = 0
        for(var i = 0; i < filtered_entradas.value.length; i++){
            total_entradas_pos_filtro += filtered_entradas.value[i].valor
        }

        var total_saidas_pos_filtro = 0
        for(var i = 0; i < filtered_saidas.value.length; i++){
            total_saidas_pos_filtro += filtered_saidas.value[i].valor
        }

        total_entradas = total_entradas_pos_filtro
        total_saidas = total_saidas_pos_filtro
    }).finally(() => {
        formFiltroData.processing = false
    })
}

// Form's Error Formatter
function errorFormat(errors) {
    let error = ""
    for (const message in errors) {
        error += errors[message];
    }

    return error
}

function handleStore(ev){
    const ev_data = ev.data

    if (estaContidoNoIntervalo(ev_data.date)){
        switch (ev.origin) {
            case 'entrada':
                loaded_entradas.value.push(ev_data)
                total_entradas.value += ev_data.valor
                break;

            case 'saida':
                loaded_saidas.value.push(ev_data)
                total_saidas.value += ev_data.valor
                break;
        }
    }
}

function handleUpdate(ev){
    const ev_data = ev.data

    if (estaContidoNoIntervalo(ev_data.date)){
        switch (ev.origin) {
            case 'entrada':
                total_entradas.value += ev.diff_value
                break;

            case 'saida':
                total_saidas.value += ev.diff_value
                break;
        }
    }
}

function handleDelete(ev){
    const ev_data = ev.data

    if (estaContidoNoIntervalo(ev_data.date)){
        switch (ev.origin) {
            case 'entrada':
                const index_entrada = loaded_entradas.value.indexOf(ev_data)
                loaded_entradas.value.splice(index_entrada, 1)
                total_entradas.value -= ev_data.valor
                break;

            case 'saida':
                const index_saida = loaded_saidas.value.indexOf(ev_data)

                if(index_saida == 0 && loaded_saidas.value.length == 1){
                    loaded_saidas.value = []
                    total_saidas.value = 0
                } else {
                    loaded_saidas.value.splice(index_saida, 1)
                    total_saidas.value -= ev_data.valor
                }

                console.log('switch - saida', loaded_saidas.value)
                break;
        }

        console.log('fora do switch', loaded_saidas.value)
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
                <!-- Filtro form -->
                <form @submit.prevent="filtrarRegistros" class="w-full rounded-2xl shadow-md bg-white p-3">
                    <div class="w-full grid grid-cols-2 gap-2">
                        <!-- Data inicial -->
                        <div>
                            <InputLabel for="data_inicio" value="Início:" />
                            <TextInput
                                id="data_inicio"
                                v-model="formFiltroData.data_inicial"
                                type="text"
                                class="mt-1 block w-full"
                                v-mask-date.br
                                required
                            />
                            <InputError class="mt-2" :message="errorFormat(formFiltroData.errors.data_inicial)" />
                        </div>

                        <!-- Data final -->
                        <div>
                            <InputLabel for="data_final" value="Fim:" />
                            <TextInput
                                id="data_final"
                                v-model="formFiltroData.data_final"
                                type="text"
                                class="mt-1 block w-full"
                                v-mask-date.br
                                required
                            />
                            <InputError class="mt-2" :message="errorFormat(formFiltroData.errors.data_final)" />
                        </div>
                    </div>
                    <div class="flex items-center justify-end mt-4">
                        <AuraRegularButton :type="'submit'" class="ms-4" :class="{ 'opacity-25': formFiltroData.processing }" :disabled="formFiltroData.processing">
                            Filtrar
                        </AuraRegularButton>
                    </div>
                </form>

                <div class="w-full grid grid-cols-3 justify-between gap-x-2" id="info_buttons">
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
                            :entradas="loaded_entradas"
                            :show_filtered="show_filtered"
                            :filtered_entradas="filtered_entradas"
                            @stored="handleStore"
                            @updated="handleUpdate"
                            @deleted="handleDelete"
                        />
                    </div>

                    <!-- Card Saídas -->
                    <div class="space-y-4 hidden transition duration-300" id="card_saidas">
                        <SaidaView
                            :saidas="loaded_saidas"
                            :show_filtered="show_filtered"
                            :filtered_saidas="filtered_saidas"
                            @stored="handleStore"
                            @updated="handleUpdate"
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
