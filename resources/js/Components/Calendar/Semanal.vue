<script setup>
import dayjs from 'dayjs';
import weekday from 'dayjs/plugin/weekday';
import weekOfYear from 'dayjs/plugin/weekOfYear';
import Modal from '@/Components/Modal.vue';
import { ref } from 'vue';

dayjs.extend(weekday)
dayjs.extend(weekOfYear)

const compromissos = [
    {dayOfWeek: 1, titulo: 'comp 1', start: '08:00', finish: '09:00'},
    {dayOfWeek: 1, titulo: 'comp 1', start: '09:00', finish: '10:00'},
    {dayOfWeek: 2, titulo: 'comp 2', start: '10:00', finish: '11:00'},
    {dayOfWeek: 3, titulo: 'comp 3', start: '10:00', finish: '11:00'},
    {dayOfWeek: 1, titulo: 'comp 4', start: '11:00', finish: '12:00'},
    {dayOfWeek: 2, titulo: 'comp 5', start: '11:00', finish: '12:00'},
    {dayOfWeek: 3, titulo: 'comp 6', start: '11:00', finish: '12:00'},
    {dayOfWeek: 4, titulo: 'comp 7', start: '16:00', finish: '17:00'},
    {dayOfWeek: 5, titulo: 'comp 8', start: '13:00', finish: '15:00'},
    {dayOfWeek: 5, titulo: 'comp 9', start: '18:00', finish: '19:00'},
    {dayOfWeek: 0, titulo: 'comp 10', start: '17:00', finish: '18:00'},
    {dayOfWeek: 0, titulo: 'comp 11', start: '16:00', finish: '17:00'},
    {dayOfWeek: 5, titulo: 'comp 12', start: '11:00', finish: '12:00'},
    {dayOfWeek: 4, titulo: 'comp 13', start: '10:00', finish: '11:00'},
    {dayOfWeek: 4, titulo: 'comp 14', start: '07:00', finish: '08:00'},
    {dayOfWeek: 6, titulo: 'comp 15', start: '07:00', finish: '08:00'},
    {dayOfWeek: 2, titulo: 'comp 16', start: '07:00', finish: '08:00'},
    {dayOfWeek: 2, titulo: 'comp 17', start: '08:00', finish: '09:00'},
    {dayOfWeek: 6, titulo: 'comp 18', start: '08:00', finish: '15:00'},
    {dayOfWeek: 4, titulo: 'comp 19', start: '12:00', finish: '14:00'},
    {dayOfWeek: 4, titulo: 'comp 20', start: '15:00', finish: '16:00'},
]

const currentYear = dayjs().year()
const currentMonth = Number(dayjs().month() + 1) < 10 ? '0' + Number(dayjs().month() + 1) : Number(dayjs().month())
const currentDay = Number(dayjs().date()) < 10 ? '0' + Number(dayjs().date()) : Number(dayjs().date())
const currentDate = `${currentYear}-${currentMonth}-${currentDay}`
const startOfWeek = dayjs(dayjs(currentDate).weekday(0)).date()
const endOfWeek = dayjs(dayjs(currentDate).weekday(6)).date()

const days = ['Dom.', 'Seg.', 'Ter.', 'Qua.', 'Qui.', 'Sex.', 'Sáb.']
const weekDays = []
for (let i = startOfWeek; i <= endOfWeek; i++) {
    weekDays.push(i)
}

const dayHours = []
for (let i = 4; i <= 24; i++){
    if (i < 10){
        i = `0${i}`
    }

    dayHours.push(i.toString() + ':00')
}

const showAddFormModal = ref(false)

const openFormCompromisso = () => {
    console.log('openFormCompromisso')
    showAddFormModal.value = true
}
</script>

<template>
    <div class="w-full space-y-4 bg-white rounded-2xl shadow-md p-3">
        <Modal :show="showAddFormModal" @close="showAddFormModal=false">
            <div class="w-full p-3 bg-white rounded-2xl">Teste</div>
        </Modal>
        <table class="w-full table-fixed">
            <thead>
                <tr>
                    <th></th>
                    <th class="text-xs sm text-center text-gray-500 p-3" v-for="(day, index) in days" :key="day"
                        :class="{'text-indigo-500 font-bold': dayjs().date() == weekDays[index], 'text-gray-500 font-light': dayjs().date() != weekDays[index]}">
                        <p>{{ day }}</p>
                        <p>{{ weekDays[index] }}</p>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="hour in dayHours" :key="hour">
                    <td class="text-xs text-start sm:text-sm sm:text-center text-gray-500">{{ hour }}</td>
                    <td v-for="(day, index) in days" :key="day" @click="openFormCompromisso" class="rounded-md hover:bg-gray-300 cursor-pointer transition duration-300 h-12">
                        <div v-for="compromisso in compromissos" :key="compromisso">
                            <button v-if="compromisso.dayOfWeek === index && compromisso.start == hour"
                            class="w-full text-center text-xs sm:text-sm bg-indigo-400 text-white p-3 rounded-md shadow-md hover:bg-aura transition duration-300">
                                {{ compromisso.titulo }}
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

