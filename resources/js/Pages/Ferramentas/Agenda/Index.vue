<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import Diario from '@/Components/Calendar/Diario.vue';
import Semanal from '@/Components/Calendar/Semanal.vue';
import { computed, ref } from 'vue';
import dayjs from 'dayjs';
import weekday from 'dayjs/plugin/weekday';
import weekOfYear from 'dayjs/plugin/weekOfYear';

dayjs.extend(weekday);
dayjs.extend(weekOfYear);

const props = defineProps({
    compromissos: Object,
});

const startOfWeek = dayjs().weekday(0).date();
const endOfWeek = dayjs().weekday(6).date();
const days = ['Dom.', 'Seg.', 'Ter.', 'Qua.', 'Qui.', 'Sex.', 'Sáb.'];

const weekDays = computed(() => {
    const dias = [];
    for (let i = startOfWeek; i <= endOfWeek; i++) {
        dias.push(i);
    }
    return dias;
});

const dayHours = computed(() => {
    const hours = [];
    for (let i = 4; i <= 24; i++) {
        if (i < 10) {
            i = `0${i}`;
        }
        hours.push(i.toString() + ':00');
    }
    return hours;
});

function showCard(card_name){
    const cards = document.getElementById('cards').children;
    const buttons = document.getElementById('info_buttons').children;

    for (let index = 0; index < cards.length; index++) {
        const card = cards[index];
        const button = buttons[index];
        var current_showing = null;

        if(!card.classList.contains('hidden')){
            current_showing = card;

            card.classList.add('opacity-0');

            setTimeout(() => {
                card.classList.remove('opacity-0');
                card.classList.add('hidden');
            }, 300);

            button.classList.replace('text-white', 'text-gray-500');
            button.classList.remove('bg-indigo-400', 'shadow-md', 'hover:shadow-none');
            button.classList.replace('hover:bg-indigo-500', 'hover:bg-gray-200');
        } else if(card.id == 'card_'+card_name){
            setTimeout(() => {
                card.classList.remove('hidden');
            }, 300);

            button.classList.replace('text-gray-500', 'text-white');
            button.classList.add('bg-indigo-400', 'shadow-md', 'hover:shadow-none');
            button.classList.replace('hover:bg-gray-200', 'hover:bg-indigo-500');
        } else {
            card.classList.add('hidden');
            button.classList.replace('text-white', 'text-gray-500');
            button.classList.remove('text-white', 'bg-indigo-400', 'shadow-md', 'hover:shadow-none');
            button.classList.replace('hover:bg-indigo-500', 'hover:bg-gray-200');
        }
    }
}

var loaded_compromissos = Object.values(props.compromissos);

// Realizar a computação do compromisso para que ele seja exibido corretamente no planner
function computeCompromisso(compromisso){
    let dia_compromisso = compromisso.data_inicio.split('-').reverse()[0];
    let index = Object.values(weekDays.value).indexOf(Number(dia_compromisso));

    compromisso.dia_compromisso = weekDays.value[index];

    let diff_hora = Number(compromisso.horario_termino) - Number(compromisso.horario_inicio);

    // Adiciona cópias do "card" do compromisso à loaded_compromissos com base na duracao do compromisso
    // A quantidade de cards adicionados é igual a quantidade de horas inteiras que o compromisso dura
    for (let i = 1; i < diff_hora; i++) {
        // Crie uma copia do compromisso, mas mantenha o formato original de Proxy(Object)
        let extensao_compromisso = JSON.parse(JSON.stringify(compromisso));
        extensao_compromisso.horario_inicio = dayHours.value[Number(compromisso.horario_inicio) + i];
        extensao_compromisso.horario_termino = dayHours.value[Number(compromisso.horario_inicio) + i + 1];

        loaded_compromissos.push(extensao_compromisso);
    }

    // Ajusta o horário de início e término do compromisso
    let index_hora_inicio = Number(compromisso.horario_inicio);
    compromisso.horario_inicio = dayHours.value[index_hora_inicio];

    // Ajusta o horário de término do compromisso
    let index_hora_termino = Number(compromisso.horario_termino);
    compromisso.horario_termino = dayHours.value[index_hora_termino];

    return compromisso;
}

// Computa os compromissos carregados
loaded_compromissos.forEach((compromisso) => {
    compromisso = computeCompromisso(compromisso);
});

const plannerData = ref({});

// Sincroniza os compromissos carregados com o planner -> { dia (0 - 6): { hora (04 - 24): compromisso (object) }
function syncPlanner(){
    // Cria a primeira e a segunda camada do planner
    weekDays.value.forEach((_, index) => {
        plannerData.value[index] = {};

        dayHours.value.forEach((hour) => {
            // index: 0 a 6; hour: 04 a 24
            plannerData.value[index][hour] = {};
        });
    });

    // Preenche o planner com os compromissos carregados, se houver (terceira camada)
    for (let i = 0; i < loaded_compromissos.length; i++) {
        let compromisso = loaded_compromissos[i];

        let dia = weekDays.value.indexOf(compromisso.dia_compromisso);
        let hora_inicio = dayHours.value.filter(hour => hour == compromisso.horario_inicio);

        plannerData.value[dia][hora_inicio] = compromisso;
    }
}

syncPlanner();

// Eventos de adição e atualização de compromissos
const handleCompromissoAdded = (compromisso) => {
    compromisso = computeCompromisso(compromisso);
    loaded_compromissos[loaded_compromissos.length] = compromisso;
    syncPlanner();
}

// Evento de atualização de compromissos
const handleCompromissoUpdated = (compromisso_atualizado) => {
    // // Recebe o compromisso editado cru e o computa
    // compromisso_atualizado = computeCompromisso(compromisso_atualizado);

    // // Encontra o compromisso editado na lista de compromissos carregados
    // let compromisso_index = loaded_compromissos.findIndex((compromisso) => compromisso.id == compromisso_atualizado.id);

    // // Atualiza o compromisso na lista de compromissos carregados
    // loaded_compromissos[compromisso_index] = compromisso_atualizado;

    console.log(compromisso_atualizado);
    syncPlanner();
}
</script>

<template>
    <AppLayout title="Agenda">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Agenda
            </h2>
        </template>

        <div class="sm:py-8 py-4 sm:mx-0 mx-3">
            <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">
                <div class="w-full grid grid-cols-3 justify-between gap-x-2" id="info_buttons">
                    <button id="button_diario" @click="showCard('diario')"
                        class="w-full mx-auto rounded-2xl text-gray-500 p-2 hover:bg-gray-200 transition duration-300">
                        <p class="w-full text-md sm:text-md">Diário</p>
                    </button>
                    <button id="button_semanal" @click="showCard('semanal')"
                        class="w-full text-white bg-indigo-400 shadow-md rounded-2xl p-2 hover:bg-indigo-500 hover:shadow-none transition duration-300">
                        <p class="w-full text-md sm:text-md">Semanal</p>
                    </button>
                    <button id="button_mensal" @click="showCard('mensal')"
                        class="w-full rounded-2xl text-gray-500 p-2 hover:bg-gray-200 transition duration-300">
                        <p class="w-full text-md sm:text-md">Mensal</p>
                    </button>
                </div>
                <div class="w-full flex flex-col" id="cards">
                    <div class="space-y-4 hidden transition duration-300" id="card_diario">
                        <Diario />
                    </div>
                    <div class="space-y-4 transition duration-300" id="card_semanal">
                        <Semanal
                            :plannerData="plannerData"
                            :weekDays="weekDays"
                            :dayHours="dayHours"
                            :days="days"
                            @added="handleCompromissoAdded"
                            @updated="handleCompromissoUpdated"
                        />
                    </div>
                    <div class="space-y-4 hidden transition duration-300" id="card_mensal">
                        <div class="w-full bg-white rounded-2xl shadow-md p-3">Mensal</div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
