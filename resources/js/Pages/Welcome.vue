<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import CardPsi from '@/Components/CardPsi.vue'
import SearchBar from '@/Components/SearchBar.vue'
import axios from 'axios';

const { canLogin, canRegister, psychologists } = defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    // psychologists: Object,
});

// const searchText = ref('');
// const searchResults = ref([]);

// const getPsys = computed(() => {
//     if (searchResults.value == null) {
//         return null;
//     } else if (searchResults.value.length == 0){
//         return psychologists;
//     }

//     return searchResults.value
// })

// var psys = getPsys
// var search_text = searchText

// const handleSearchEvent = (searchText) => {
//     axios.get(route('api.search'), {
//         params: {
//             search: searchText
//         }
//     }).then(response => {
//         search_text = searchText
//         searchResults.value = response.data.resultados;
//         psys = getPsys
//     }).catch(error => {
//         console.error(error);
//     });
// };

// const handleResetSearch = () => {
//     searchText.value = '';
//     search_text = searchText.value

//     searchResults.value = []; // Clear search results

//     psys = getPsys; // Update computed property
// };
</script>

<template>
    <Head title="Olá" />

    <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-blue-500 selection:text-white">
        <div v-if="canLogin" class="sm:fixed sm:top-0 sm:end-0 p-6 text-end z-10">
            <Link v-if="$page.props.auth.user" :href="route('web.home')" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Dashboard</Link>

            <template v-else>
                <Link :href="route('login')" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Log in</Link>

                <Link v-if="canRegister" :href="route('register')" class="ms-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Register</Link>
            </template>
        </div>
        <!-- <div class="max-w-xl w-full lg:p-8">
            <div class="mx-2 p-3 lg:p-0 space-y-6">
                <p class="w-full text-center text-md sm:text-lg mt-10">Profissionais de <strong>Psicologia</strong> em <strong>Londrina - PR</strong></p>
                <div class="w-full flex flex-row justify-center">
                    <SearchBar @search="handleSearchEvent" @reset:search="handleResetSearch" :modelValue="searchText"/>
                </div>
                <div v-if="psys != null" class="space-y-4">
                    <p v-if="search_text != ''" class="w-full text-center text-lg">Resultados encontrados com "<strong>{{ search_text }}</strong>"</p>
                    <CardPsi v-for="psy in psys" :key="psy.id" :psy="psy"/>
                </div>
                <div v-else class="space-y-4">
                    <p class="w-full text-center text-lg">Não encontrei nenhum resultado com "<strong>{{ search_text }}</strong>"</p>
                </div>
            </div>
        </div> -->
    </div>
</template>
