<script setup>
import { Head, Link } from '@inertiajs/vue3';

const { psy } = defineProps({psy: Object});

</script>

<template>
    <Head :title="psy.name" />

    <div class="relative flex justify-center items-center min-h-screen bg-gray-100">
        <div v-if="canLogin" class="sm:fixed sm:top-0 sm:end-0 p-6 text-end z-10">
            <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Dashboard</Link>

            <template v-else>
                <Link :href="route('login')" class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Log in</Link>

                <Link v-if="canRegister" :href="route('register')" class="ms-4 font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Register</Link>
            </template>
        </div>

        <div class="max-w-xl w-full lg:p-8">
            <div class="mx-2 p-3 lg:p-0 space-y-6">
                <div class="flex justify-between">
                    <Link :href="route('web.home')"
                        class="bg-gray-200 rounded-full p-1 text-gray-500 mt-14 sm:mt-0">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                    </Link>
                </div>
                <div class="w-full p-3 bg-white rounded-2xl shadow-md space-y-3">
                    <div class="w-full flex inline-block items-center justify-center mt-1">
                        <img src="../../../public/storage/default_no_gender.jpg" alt="users" class="h-24 w-24 rounded-full inline-block object-cover flex-shrink-0">
                    </div>
                    <div class="w-full flex flex-col">
                        <p class="w-full text-center font-bold text-md text-black">{{ psy.name }}</p>
                        <div class="flex flex-row items-center justify-between">
                            <!-- Approach -->
                            <div class="flex flex-row items-center space-x-1">
                                <p class="text-sm text-gray-500">{{ psy.approach }}</p>
                            </div>
                        </div>

                        <!-- Descrição -->
                        <span class="text-sm text-gray-500">{{ psy.service_description }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
