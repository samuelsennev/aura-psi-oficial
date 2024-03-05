<template>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
        <div class="mt-6">
            <slot name="logo" />
        </div>

        <div class="w-full sm:max-w-md my-6">
            <div class="mx-3 px-6 py-4 bg-white shadow-lg overflow-hidden rounded-2xl">
                <slot />
            </div>
        </div>
    </div>
</template>
