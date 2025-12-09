<script setup lang="ts">
import AppLayout from '@/components/AppLayout.vue';
import { FlashMessage } from '@/types/flash';
import { useForm } from '@inertiajs/vue3';

const { flash } = defineProps<{ flash: FlashMessage }>();

const form = useForm({
  name: '',
});

const onSubmit = () => {
  form.post('/categories');
};
</script>

<template>
  <AppLayout title="Tambah Category" :flash="flash">
    <form @submit.prevent="onSubmit" class="mx-auto my-8 max-w-sm">
      <div class="mb-5">
        <label for="name" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Category Name</label>
        <input
          type="text"
          id="name"
          v-model="form.name"
          class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-500 dark:focus:ring-blue-500"
          required
        />
      </div>

      <div v-if="form.errors.name" class="mb-4 rounded-lg bg-red-50 p-4 text-sm text-red-800 dark:bg-gray-800 dark:text-red-400" role="alert">
        {{ form.errors.name }}
      </div>

      <button
        type="submit"
        class="me-2 mb-2 w-full cursor-pointer rounded-lg bg-blue-700 px-5 py-2.5 text-center text-sm font-medium text-white hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 focus:outline-none sm:w-auto dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
      >
        Buat
      </button>
      <a
        href="/categories"
        class="me-2 mb-2 rounded-lg border border-gray-200 bg-white px-5 py-2.5 text-sm font-medium text-gray-900 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white dark:focus:ring-gray-700"
      >
        Batal
      </a>
    </form>
  </AppLayout>
</template>
