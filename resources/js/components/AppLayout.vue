<script setup lang="ts">
import Navbar from '@/components/Navbar.vue';
</script>

<template>
  <Navbar />

  <main class="mx-auto mt-15 flex max-w-7xl flex-wrap items-center justify-between p-4">
    <slot />
  </main>
</template>
