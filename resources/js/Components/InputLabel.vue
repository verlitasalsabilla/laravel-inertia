<script setup>
defineProps({
    value: {
        type: String,
    },
});
</script>

<template>
    <!-- Label input yang meneruskan atribut aksesibilitas dan konten slot. -->
    <label class="block text-sm font-medium text-gray-700">
        <span v-if="value">{{ value }}</span>
        <span v-else><slot /></span>
    </label>
</template>
