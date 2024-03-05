<script setup>
import { defineAsyncComponent, ref, reactive } from 'vue'
import AuraRegularButton from '@/Components/AuraRegularButton.vue'
import dayjs from 'dayjs'

const Day = defineAsyncComponent(() => import('@/Components/Calendar/Day.vue'))
const Month = defineAsyncComponent(() => import('@/Components/Calendar/Month.vue'))

const selectedDate = ref(dayjs().date())
const selectedValues = reactive({
    month: dayjs().month(),
    year: dayjs().year()
})

const showWeekPlanner = ref(false)

function changeSelectedMonth(value){
    selectedValues.month = value
}

function showWeek(value){
    console.log(value)
}
</script>

<template>
    <div class="flex justify-end">
        <AuraRegularButton>
            <p>Adicionar</p>
        </AuraRegularButton>
    </div>
    <div class="bg-white overflow-hidden shadow-md rounded-2xl">
        <div class="w-full p-3 space-y-6">
            <div class="flex sspace-x-5">
                <div class="flex flex-row flex-grow">
                    <Month @selected="changeSelectedMonth"/>
                </div>
            </div>
            <Day @selected="showWeek" :selectedValues="selectedValues" :selectedDate="selectedDate" />
        </div>
    </div>
    <div v-if="showWeekPlanner == true">
        <div class="bg-white overflow-hidden shadow-md rounded-2xl">Oi</div>
    </div>
</template>
