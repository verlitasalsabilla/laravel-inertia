<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const search = ref(new URLSearchParams(window.location.search).get('search') ?? '');

// Menjaga kata kunci pencarian di URL dan mempertahankan posisi halaman.
const submitSearch = () => {
  const keyword = search.value.trim();

  if (keyword) {
    router.get('/posts', { search: keyword }, { preserveState: true, preserveScroll: true });
    return;
  }

  router.get('/posts', {}, { preserveState: true, preserveScroll: true });
};
</script>
<template>
  <!-- Kerangka halaman dengan navigasi, pencarian, dan area konten. -->
  <div>
    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
      <div class="container">
        <Link class="navbar-brand" href="/posts">LARAVEL + VUE + INERTIA.JS</Link>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
          <ul class="navbar-nav me-auto mb-2 mb-md-0">
            <li class="nav-item">
              <Link class="nav-link" href="/posts">BERANDA</Link>
            </li>
            <li class="nav-item">
              <Link class="nav-link" href="/posts">POST</Link>
            </li>
            <li class="nav-item">
              <Link class="nav-link border-0 bg-transparent" href="/logout" method="post" as="button" type="button">LOGOUT</Link>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="https://santrikoding.com/ebook" target="_blank">EBOOK</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="https://santrikoding.com/tutorial-set" target="_blank">TUTORIAL SET</a>
            </li>
          </ul>
          <form class="d-flex" @submit.prevent="submitSearch">
            <input v-model="search" class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
            <button class="btn btn-success" type="submit">Search</button>
          </form>
        </div>
      </div>
    </nav>
    <main class="container mt-5">
      <slot />
    </main>
  </div>
</template>
<style scoped>
    .mt-5 {
      margin-top: 100px!important;
    }
</style>
