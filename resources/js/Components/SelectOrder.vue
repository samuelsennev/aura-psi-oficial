<script setup>
import { ref, defineProps } from 'vue'

const { modelValue } = defineProps(['modelValue']);
const emit = defineEmits(['update:modelValue'])

const initialText = ref("Escolher");
const showing = ref(false);
const selectedItem = ref(null);

var isFilterDirty = false

function showHide() {
    var select_items = document.getElementById('select_items')

    if (showing.value == false) {
        select_items.classList.remove('hidden')

        setTimeout(() => {
           select_items.classList.replace('opacity-0', 'opacity-100')
        }, 3);
    } else {
        select_items.classList.replace('opacity-100', 'opacity-0')

        setTimeout(() => {
           select_items.classList.add('hidden')
        }, 300);
    }

    showing.value = !showing.value;
}

function handleMenuItemClick(index) {
    selectedItem.value = index;
    updateInitialText();
    showHide();
    emit('update:modelValue', selectedItem.value);

    isFilterDirty = true
}

function updateInitialText() {
    switch (selectedItem.value) {
        case 0:
            initialText.value = "Maior preço";
            break;
        case 1:
            initialText.value = "Menor preço";
            break;
    }
}

function resetFilter(){
    initialText.value = 'Escolher'
    selectedItem.value = null
    isFilterDirt = false

    emit('update:modelValue', null);
}
</script>

<template>
    <div class="relative inline-block text-left">
        <div>
            <button @click="showHide" type="button" class="inline-flex w-full justify-center gap-x-1.5 rounded-xl bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-md ring-1 ring-inset ring-gray-300 hover:bg-gray-50" id="menu-button" aria-expanded="true" aria-haspopup="true">
                {{ initialText }}
                <svg class="-mr-1 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>
        <div class="hidden transition duration-300 opacity-0 absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
        role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1" id="select_items">
            <div role="none">
                <button
                    @click="handleMenuItemClick(0)"
                    class="w-full transition hover:bg-gray-200 duration-300 text-gray-700 block px-4 py-2 text-sm"
                    role="menuitem" tabindex="-1" id="menu-item-0">
                        Maior preço
                </button>
                <hr>
                <button
                    @click="handleMenuItemClick(1)"
                    class="w-full transition hover:bg-gray-200 duration-300 text-gray-700 block px-4 py-2 text-sm"
                    role="menuitem" tabindex="-1" id="menu-item-1">
                        Menor preço
                </button>
            </div>
        </div>
    </div>
    <div v-if="isFilterDirty" class="relative inline-block text-left">
        <button @click="resetFilter" type="button" class="inline-flex w-full justify-center rounded-xl bg-blue-500 px-3 py-2 text-sm font-semibold text-white shadow-md hover:bg-blue-200 transition duration-300"
        id="menu-button" aria-expanded="true" aria-haspopup="true">
            Redefinir
        </button>
    </div>
</template>
