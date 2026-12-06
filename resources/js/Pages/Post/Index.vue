<script setup>
import Layout from '../../Layouts/App.vue'
import { Link, router } from '@inertiajs/vue3'

// Menerima daftar post dari controller, termasuk kondisi daftar kosong.
const props = defineProps({
    posts: {
        type: Array,
        default: () => []
    }
})

// Meminta konfirmasi sebelum mengirim permintaan penghapusan post.
const deletePost = (id) => {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        router.delete(`/posts/${id}`)
    }
}
</script>

<template>
    <Layout>
        <div class="mt-5">
            <div v-if="$page.props.flash?.message" class="alert alert-success" role="alert">
                {{ $page.props.flash.message }}
            </div>

            <div class="mb-3">
                <Link v-if="$page.props.auth?.user" href="/posts/create" class="btn btn-md btn-primary">TAMBAH DATA</Link>
            </div>

            <div class="card border-0 rounded shadow-sm">
                <div class="card-body">
                    <div v-if="props.posts.length === 0" class="text-muted">
                        Belum ada data post.
                    </div>

                    <table v-else class="table">
                        <thead>
                            <tr>
                                <th scope="col">TITLE</th>
                                <th scope="col">CONTENT</th>
                                <th v-if="$page.props.auth?.user" scope="col">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="post in props.posts" :key="post.id">
                                <td>{{ post.title }}</td>
                                <td>{{ post.content }}</td>
                                <td v-if="$page.props.auth?.user" class="text-center">
                                    <Link :href="`/posts/${post.id}/edit`" class="btn btn-sm btn-warning me-2">EDIT</Link>
                                    <button type="button" class="btn btn-sm btn-danger" @click="deletePost(post.id)">DELETE</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </Layout>
</template>
