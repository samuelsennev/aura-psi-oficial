<script setup>
import { ref } from 'vue';
import dayjs from 'dayjs'
import {ChevronLeftIcon, ChevronRightIcon} from '@heroicons/vue/24/outline'

const yearEmit = defineEmits(['selected'])
const year = ref(dayjs().year())

function changeYear(value){
    year.value += value
    yearEmit('selected', year.value)
}
</script>

<template>
    <div class="p-3 rounded-t-2xl grid place-items-center">
        <span class="flex items-center space-x-3 select-none">
            <div class="p-1 rounded-full cursor-pointer hover:bg-gray-200 transition duration-300">
                <ChevronLeftIcon class="h-5 w-5 text-gray-400" @click="() => changeYear(-1)"/>
            </div>
            <span>{{ year }}</span>
            <div class="p-1 rounded-full cursor-pointer hover:bg-gray-200 transition duration-300">
                <ChevronRightIcon class="h-5 w-5 text-gray-400" @click="() => changeYear(1)"/>
            </div>
        </span>
    </div>
</template>
