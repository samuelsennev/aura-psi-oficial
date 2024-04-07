<script setup>
import { ref, computed } from 'vue'
import TextInput from '@/Components/TextInput.vue'

const { modelValue } = defineProps(['modelValue']);
const searchText = ref(modelValue);
const emit = defineEmits(['search', 'reset:search']);
const showResetButton = computed(() => searchText.value.length > 0);

const search = () => {
    emit('search', searchText.value);
}

const resetSearch = () => {
    emit('reset:search');
    searchText.value = ''; // Clear search text after reset
};
</script>

<template>
    <div class="w-full rounded-2xl shadow-md bg-white space-x-2 p-2">
        <div class="flex items-center justify-between">
            <TextInput v-model="searchText"
                class="w-full rounded-xl border-none shadow-none outline-none focus:ring-0 focus:border-transparent items-center"
                placeholder="Palavra-chave"
            />
            <div class="flex inline-flex space-x-2">
                <button @click="search" class="p-2 rounded-xl shadow-md bg-indigo-400 hover:bg-indigo-400 transition duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </button>
                <button v-if="showResetButton" @click="resetSearch" class="p-2 rounded-xl shadow-md bg-gray-300 hover:bg-gray-400 transition duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-gray-700">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</template>
