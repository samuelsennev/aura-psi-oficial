<script setup>
defineProps({
    type: {
        type: String,
        default: 'button',
    },
    disabled: {
        type: Boolean,
        default: false
    }
});
</script>

<template>
    <button :type="type" :disabled="disabled"
        class="
            inline-flex items-center justify-center
            bg-indigo-400 hover:bg-aura active:bg-aura-light
            rounded-xl px-4 py-2 border border-transparent
            shadow-md hover:shadow-none
            text-sm text-white
            focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
            transition ease-in-out duration-300">
        <slot />
    </button>
</template>
