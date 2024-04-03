<script setup>
import { defineAsyncComponent, ref, reactive, watch, onMounted, onBeforeUnmount } from 'vue'
import dayjs from 'dayjs';
import weekday from 'dayjs/plugin/weekday';
import weekOfYear from 'dayjs/plugin/weekOfYear';
import axios from 'axios';

dayjs.extend(weekday);
dayjs.extend(weekOfYear);

const selectedValues = reactive({
    month: dayjs().month(),
    year: dayjs().year()
})

const days = ['D', 'S', 'T', 'Q', 'Q', 'S', 'S']
const dates = ref({day: Number, date: Number})
const date = ref(null)
const weekStart = ref(null);

onMounted(() => {
    generateDates();
});

watch(() => selectedValues, (v) => {
    generateDates(v.month, v.year);
}, { deep: true });

function generateDates(m = dayjs().month(), y = dayjs().year()) {
    dates.value = [];
    let d = dayjs().month(m).year(y);
    const daysInMonth = d.daysInMonth();
    for (let i = 1; i <= daysInMonth; i++) {
        dates.value.push({
            date: i,
            day: d.date(i).day()
        });
    }
    weekStart.value = d.startOf('week');
}

const compromissos_diarios = ref(null);
const day_clicked = ref(null);
async function selected(d) {
    day_clicked.value = d.date;
    let date_cards = document.getElementById('date_cards');
    let cards = date_cards.children;

    for (let index = 0; index < cards.length; index++) {
        const card = cards[index];
        if (card.id == d.date) {
            compromissos_diarios.value = await axios.get(route('api.get.diario', d.date)).then(response => {
                return response.data.compromissos;
            });

            card.classList.remove('hidden');
        } else {
            card.classList.add('hidden');

        }
    }
}

const formattedHorario = (horario) => {
    // 0 == 04:00 -> 20 == 24:00
    let hora = horario + 4;
    return hora < 10 ? `0${hora}:00` : `${hora}:00`;
}

const formattedRecorrencia = (req) => {
    switch (req) {
        case '0':
            return 'Apenas hoje';
            break
        case '1':
            return 'Todos os dias úteis';
            break
        case '2':
            return 'Toda semana';
            break
        case '3':
            return 'Todo mês';
            break
        default:
            return 'Recorrência não identificada';
            break
    }
}

onBeforeUnmount(() => {
    day_clicked.value = null;
    compromissos_diarios.value = null;
});
</script>

<template>
    <div class="w-full p-3 space-y-6 bg-white overflow-hidden shadow-md rounded-2xl">
        <div class="grid grid-cols-7 place-items-center gap-4 gap-y-6 p-3">
            <div v-for="day in days" :key="day">
                <span class="text-gray-500">{{ day }}</span>
            </div>

            <template v-for="(d, index) in dates" :key="d"
                class="sm:py-8 flex flex-row items-center w-full sm:h-12 rounded-2xl hover:bg-gray-300 cursor-pointer transition duration-300">
                <template v-if="index == 0">
                    <div v-for="i in d.day" :key="i"></div>
                </template>

                <button @click="selected(d)" class="w-9 h-9 rounded-2xl text-center text-gray-500 hover:bg-gray-300 transition duration-300"
                :class="{
                    'bg-aura-light text-white font-bold shadow-md hover:shadow-none':
                        d.date == dayjs().date() &&
                        selectedValues.month == dayjs().month() &&
                        selectedValues.year == dayjs().year(),

                    'bg-green-400 text-white font-bold shadow-md hover:shadow-none': d.date == day_clicked,
                    }
                ">
                    <span>
                        {{ d.date }}
                    </span>
                </button>
            </template>
        </div>
    </div>

    <div id="date_cards">
        <div v-for="(d, index) in dates" :key="d" class="w-full hidden overflow-hidden bg-white shadow-md rounded-2xl p-3" :id="d.date">
            <div v-if="compromissos_diarios" class="space-y-4">
                <p class="w-full font-bold text-lg">Compromissos do dia {{ d.date < 10 ? '0' + d.date : d.date }}</p>
                <div v-for="compromisso in compromissos_diarios" :key="compromisso">
                    <div class="w-full bg-gray-100 p-3 rounded-2xl">
                        <p class="text-gray-500">Compromisso: {{ compromisso.titulo }}</p>
                        <p class="text-gray-500">Horário: {{ formattedHorario(compromisso.horario_inicio) }} - {{ formattedHorario(compromisso.horario_termino) }}</p>
                        <p class="text-gray-500">Recorrência: {{ formattedRecorrencia(compromisso.recorrencia) }}</p>
                    </div>
                </div>
            </div>

            <div v-else>
                <p class="text-gray-500 text-center">Nenhum compromisso para o dia {{ d.date < 10 ? '0' + d.date : d.date }}</p>
            </div>
        </div>
    </div>
</template>
