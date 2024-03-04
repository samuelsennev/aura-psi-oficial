<script setup>
import { ref, computed } from 'vue';
import dayjs from 'dayjs'
import {ChevronLeftIcon, ChevronRightIcon} from '@heroicons/vue/24/outline'

const monthEmit = defineEmits(['selected'])
const month = ref(dayjs().month())

const months = 'Janeiro_Fevereiro_Março_Abril_Maio_Junho_Julho_Agosto_Setembro_Outubro_Novembro_Dezembro'.split('_')
const computedMonth = computed(() => {
    let index = month.value % 12

    if (index < 0){
        index += 12
    }

    return months[index]
})

function changeMonth(value){
    month.value += value
    monthEmit('selected', month.value)
}
</script>

<template>
    <div class="p-3 rounded-t-2xl grid place-items-center">
        <span class="flex items-center space-x-3 select-none">
            <div class="p-1 rounded-full cursor-pointer hover:bg-gray-200 transition duration-300">
                <ChevronLeftIcon class="h-5 w-5 text-gray-400" @click="() => changeMonth(-1)"/>
            </div>
            <span>{{ computedMonth }}</span>
            <div class="p-1 rounded-full cursor-pointer hover:bg-gray-200 transition duration-300">
                <ChevronRightIcon class="h-5 w-5 text-gray-400" @click="() => changeMonth(1)"/>
            </div>
        </span>
    </div>
</template>
