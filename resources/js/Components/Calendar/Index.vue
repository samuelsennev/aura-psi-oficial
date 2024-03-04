<script setup>
import { defineAsyncComponent, ref, reactive } from 'vue';
import AuraRegularButton from '@/Components/AuraRegularButton.vue'
import dayjs from 'dayjs'

const Year = defineAsyncComponent(() => import('@/Components/Calendar/Year.vue'))
const Month = defineAsyncComponent(() => import('@/Components/Calendar/Month.vue'))
const Week = defineAsyncComponent(() => import('@/Components/Calendar/Week.vue'))
const Day = defineAsyncComponent(() => import('@/Components/Calendar/Day.vue'))

const selectedDate = ref(dayjs().date())
const selectedValues = reactive({
    month: dayjs().month(),
    year: dayjs().year()
})

const showWeek = ref(1)

function changeSelectedYear(value){
    selectedValues.year = value
}

function changeSelectedMonth(value){
    selectedValues.month = value
}

function openWeekView(switcher){
    showWeek.value *= switcher
}
</script>

<template>
    <!-- <div class="flex flex-row items-center">
        <div class="w-full flex flex-row items-end justify-between">
            <div class="w-full">
                <p class="font-bold">{{ today('month') }}</p>
            </div>
            <div class="flex flex-row items-center space-x-2">
                <AuraRegularButton>
                    <p>Adicionar</p>
                </AuraRegularButton>
            </div>
        </div>
    </div> -->
    <div class="bg-white overflow-hidden shadow-md rounded-2xl">
        <div class="w-full p-3 space-y-2">
            <div class="flex space-x-5">
                <div class="flex flex-row flex-grow">
                    <Month @selected="changeSelectedMonth"/>
                    <!-- <Year @selected="changeSelectedYear"/> -->
                </div>
            </div>
            <Day @selected="openWeekView(-1)" :selectedValues="selectedValues" :selectedDate="selectedDate" />
        </div>
    </div>
    <!-- <Week /> -->
</template>
