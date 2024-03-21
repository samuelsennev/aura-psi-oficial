<script setup>
import dayjs from 'dayjs'
import weekday from 'dayjs/plugin/weekday'
import weekOfYear from 'dayjs/plugin/weekOfYear'

dayjs.extend(weekday)
dayjs.extend(weekOfYear)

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
    // dayHours.push(i.toString() + ':30')
}

const compromissos = [
    {dayOfWeek: 1, titulo: 'comp.', start: '08:00', finish: '10:00'},
    {dayOfWeek: 2, titulo: 'comp.', start: '10:00', finish: '11:00'},
    {dayOfWeek: 3, titulo: 'comp.', start: '10:00', finish: '11:00'},
    {dayOfWeek: 1, titulo: 'comp.', start: '11:00', finish: '12:00'},
    {dayOfWeek: 2, titulo: 'comp.', start: '11:00', finish: '12:00'},
    {dayOfWeek: 3, titulo: 'comp.', start: '11:00', finish: '12:00'},
    {dayOfWeek: 4, titulo: 'comp.', start: '16:00', finish: '17:00'},
    {dayOfWeek: 5, titulo: 'comp.', start: '13:00', finish: '15:00'},
    {dayOfWeek: 5, titulo: 'comp.', start: '18:00', finish: '19:00'},
    {dayOfWeek: 0, titulo: 'comp.', start: '17:00', finish: '18:00'},
    {dayOfWeek: 0, titulo: 'comp.', start: '16:00', finish: '17:00'},
    {dayOfWeek: 5, titulo: 'comp.', start: '11:00', finish: '12:00'},
    {dayOfWeek: 4, titulo: 'comp.', start: '10:00', finish: '11:00'},
    {dayOfWeek: 4, titulo: 'comp.', start: '07:00', finish: '08:00'},
    {dayOfWeek: 6, titulo: 'comp.', start: '07:00', finish: '08:00'},
    {dayOfWeek: 2, titulo: 'comp.', start: '07:00', finish: '08:00'},
    {dayOfWeek: 2, titulo: 'comp.', start: '08:00', finish: '09:00'},
    {dayOfWeek: 6, titulo: 'comp.', start: '08:00', finish: '15:00'},
    {dayOfWeek: 4, titulo: 'comp.', start: '12:00', finish: '14:00'},
    {dayOfWeek: 4, titulo: 'comp.', start: '15:00', finish: '16:00'},
]
</script>

<template>
    <div class="w-full space-y-4 bg-white rounded-2xl shadow-md p-3">
        <table class="w-full table-fixed">
            <thead>
                <tr>
                    <th></th>
                    <th class="text-xs sm:text-base text-center text-gray-500 p-3" v-for="(day, index) in days" :key="day"
                        :class="{'text-indigo-500 font-bold': dayjs().date() == weekDays[index], 'text-gray-500 font-light': dayjs().date() != weekDays[index]}">
                        <p>{{ day }}</p>
                        <p>{{ weekDays[index] }}</p>
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="hour in dayHours" :key="hour">
                    <td class="text-xs text-start sm:text-sm sm:text-center text-gray-500">{{ hour }}</td>
                    <td v-for="(day, index) in days" :key="day" class="rounded-md hover:bg-gray-300 cursor-pointer transition duration-300 h-12">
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

