<script setup>
import SectionTitle from './SectionTitle.vue';
</script>

<template>
    <div class="md:grid md:grid-cols-3 md:gap-6 mx-3">
        <SectionTitle>
            <template #title>
                <slot name="title" />
            </template>
            <template #description>
                <slot name="description" />
            </template>
        </SectionTitle>

        <div class="mt-5 sm:mt-0 md:col-span-2">
            <div class="px-4 py-5 sm:p-4 bg-white shadow-md rounded-2xl">
                <slot name="content" />
            </div>
        </div>
    </div>
</template>
