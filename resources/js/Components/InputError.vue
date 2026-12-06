<script setup>
defineProps({
    message: {
        type: String,
    },
});
</script>

<template>
    <!-- Menampilkan pesan validasi hanya saat tersedia. -->
    <div v-show="message">
        <p class="text-sm text-red-600">
            {{ message }}
        </p>
    </div>
</template>
