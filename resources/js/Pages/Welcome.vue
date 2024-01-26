<script setup>
import { Head, Link } from '@inertiajs/vue3';
import CardPsi from '@/Components/CardPsi.vue'
import SelectOrder from '@/Components/SelectOrder.vue'

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});
</script>

<template>
    <Head title="Olá" />

    <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-blue-500 selection:text-white">
        <div v-if="canLogin" class="sm:fixed sm:top-0 sm:end-0 p-6 text-end z-10">
            <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Dashboard</Link>

            <template v-else>
                <Link :href="route('login')" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Log in</Link>

                <Link v-if="canRegister" :href="route('register')" class="ms-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Register</Link>
            </template>
        </div>

        <div class="max-w-xl w-full lg:p-8">
            <div class="mx-2 p-3 lg:p-0 space-y-8">
                <p class="w-full text-center text-lg mt-14">Profissionais da <strong>Psicologia</strong> em <strong>Londrina - PR</strong></p>
                <div class="w-full flex flex-row justify-center">
                    <div class="flex flex-row items-center space-x-2">
                        <p>Ordenar por:</p>
                        <SelectOrder/>
                    </div>
                </div>
                <div class="space-y-4">
                    <CardPsi/>
                    <CardPsi/>
                    <CardPsi/>
                    <CardPsi/>
                    <CardPsi/>
                    <CardPsi/>
                    <CardPsi/>
                    <CardPsi/>
                    <CardPsi/>
                    <CardPsi/>
                    <CardPsi/>
                    <CardPsi/>
                    <CardPsi/>
                    <CardPsi/>
                    <CardPsi/>
                </div>
            </div>
        </div>
    </div>
</template>
