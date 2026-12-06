<script setup>
import { onMounted, ref } from 'vue';

const model = defineModel({
    type: String,
    required: true,
});

const input = ref(null);

// Memfokuskan kolom saat diminta oleh atribut autofocus.
onMounted(() => {
    if (input.value.hasAttribute('autofocus')) {
        input.value.focus();
    }
});

// Menyediakan aksi fokus bagi formulir induk, misalnya setelah validasi gagal.
defineExpose({ focus: () => input.value.focus() });
</script>

<template>
    <!-- Kolom teks terkontrol yang dapat difokuskan dari komponen induk. -->
    <input
        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        v-model="model"
        ref="input"
    />
</template>
