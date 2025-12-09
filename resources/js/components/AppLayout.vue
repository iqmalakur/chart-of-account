<script setup lang="ts">
import Navbar from '@/components/Navbar.vue';
import { FlashMessage } from '@/types/flash';

const { title, flash } = defineProps<{ title: string; flash: FlashMessage }>();
</script>

<template>
  <Navbar />

  <main class="mx-auto mt-15 flex max-w-7xl flex-wrap items-center justify-between p-4">
    <section class="my-5 w-full">
      <h2 class="mb-5 text-center text-4xl font-bold dark:text-white">{{ title }}</h2>

      <div v-if="flash.error" class="mb-4 rounded-lg bg-red-50 p-4 text-sm text-red-800 dark:bg-gray-800 dark:text-red-400" role="alert">
        {{ flash.error }}
      </div>
      <div v-if="flash.success" class="mb-4 rounded-lg bg-green-50 p-4 text-sm text-green-800 dark:bg-gray-800 dark:text-green-400" role="alert">
        {{ flash.success }}
      </div>

      <slot />
    </section>
  </main>
</template>
