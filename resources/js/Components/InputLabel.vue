<template>
    <label class="block text-sm font-medium text-stone-700 mb-1.5">
        <span v-if="value">{{ value }}</span>
        <span v-else><slot /></span>
    </label>
</template>
