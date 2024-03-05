<script setup>
import { watch, onMounted, ref } from 'vue'
import dayjs from 'dayjs'
// import weekday from 'dayjs/plugin/weekday'
// import weekOfYear from 'dayjs/plugin/weekOfYear'

// dayjs.extend(weekday)
// dayjs.extend(weekOfYear)

const dateEmit = defineEmits(['selected'])

const dateProps = defineProps({
    selectedValues: Object,
    selectedDate: Number,
    // showOnlyWeek: Boolean
})

const days = ['D', 'S', 'T', 'Q', 'Q', 'S', 'S']
const monthDates = ref({day: Number, date: Number})
const date = ref(null)

// const currentYear = dayjs().year()
// const currentMonth = Number(dayjs().month() + 1) < 10 ? '0' + Number(dayjs().month() + 1) : Number(dayjs().month())
// const currentDay = Number(dayjs().date()) < 10 ? '0' + Number(dayjs().date()) : Number(dayjs().date())
// const currentDate = `${currentYear}-${currentMonth}-${currentDay}`
// const startOfWeek = dayjs(dayjs(currentDate).weekday(0)).date()
// const endOfWeek = dayjs(dayjs(currentDate).weekday(6)).date()

// const weekDays = []
// for (let i = startOfWeek; i <= endOfWeek; i++) {
//     weekDays.push(i)
// }

function generateDates(m = dayjs().month(), y = dayjs().year()) {
    monthDates.value = [];

    let d = dayjs().month(m).year(y);
    const daysInMonth = d.daysInMonth();

    for (let i = 1; i <= daysInMonth; i++) {
        monthDates.value.push({
            date: i,
            day: d.date(i).day()
        });
    }
}

function selected(d) {
    date.value = d.date;
    dateEmit('selected', d);
}

onMounted(() => {
    generateDates();
});

watch(() => dateProps.selectedValues, (v) => {
    generateDates(v.month, v.year);
}, { deep: true });
</script>

<template>
    <div class="grid grid-cols-7 place-items-center gap-4">
        <div v-for="day in days" :key="day">
            <span class="text-gray-500">{{ day }}</span>
        </div>

        <template v-for="(d, index) in monthDates" :key="d"
            class="sm:py-8 flex flex-row items-center w-full sm:h-12 rounded-2xl hover:bg-gray-300 cursor-pointer transition duration-300">
            <template v-if="index == 0">
                <div v-for="i in d.day" :key="i"></div>
            </template>

            <button @click="selected(d)"
            class="w-9 h-9 rounded-2xl text-center text-gray-500 hover:bg-gray-300 transition duration-300"
            :class="{
                'bg-aura-light text-white font-bold shadow-md hover:shadow-none':
                    d.date == dayjs().date() &&
                    dateProps.selectedValues.month == dayjs().month() &&
                    dateProps.selectedValues.year == dayjs().year(),
                }
            ">
                <span>
                    {{ d.date }}
                </span>
            </button>
        </template>
    </div>
</template>
