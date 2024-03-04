<script setup>
import { watch, onMounted, ref } from 'vue'
import dayjs from 'dayjs'

const dateProps = defineProps({
    selectedValues: Object,
    selectedDate: Number
})

const days = ['D', 'S', 'T', 'Q', 'Q', 'S', 'S']
const dates = ref({day: Number, date: Number})
const date = ref(null)
const weekStart = ref(null);

const dateEmit = defineEmits(['selected'])

onMounted(() => {
    generateDates();
});

watch(() => dateProps.selectedValues, (v) => {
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

function selected(d) {
    date.value = d.date;
    dateEmit('selected', d);
}
</script>

<template>
    <div class="grid grid-cols-7 place-items-center gap-4">
        <div v-for="day in days" :key="day">
            <span class="text-gray-500">{{ day }}</span>
        </div>

        <template v-for="(d, index) in dates" :key="d"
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
