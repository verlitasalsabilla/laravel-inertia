<script setup>
import Layout from '../../Layouts/App.vue'
import { Link, useForm } from '@inertiajs/vue3'

// Menyimpan nilai formulir serta status dan kesalahan validasi dari Inertia.
const form = useForm({
    title: '',
    content: ''
})

// Mengirim post baru ke endpoint penyimpanan.
const submit = () => {
    form.post('/posts')
}
</script>

<template>
    <Layout>
        <div class="mt-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>TAMBAH DATA</h4>
                <Link href="/posts" class="btn btn-secondary btn-sm">KEMBALI</Link>
            </div>

            <div class="card border-0 rounded shadow-sm">
                <div class="card-body">
                    <form @submit.prevent="submit">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input v-model="form.title" type="text" class="form-control" :class="{ 'is-invalid': form.errors.title }">
                            <div v-if="form.errors.title" class="invalid-feedback d-block">{{ form.errors.title }}</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <textarea v-model="form.content" class="form-control" rows="5" :class="{ 'is-invalid': form.errors.content }"></textarea>
                            <div v-if="form.errors.content" class="invalid-feedback d-block">{{ form.errors.content }}</div>
                        </div>

                        <button type="submit" class="btn btn-primary" :disabled="form.processing">SIMPAN</button>
                    </form>
                </div>
            </div>
        </div>
    </Layout>
</template>
