<script setup lang="ts">
import AppLayout from '@/components/AppLayout.vue';
import { Category } from '@/types/category';
import { FlashMessage } from '@/types/flash';
import { MasterCoa } from '@/types/master-coa';
import { useForm } from '@inertiajs/vue3';

const { flash, categories, masterCoa } = defineProps<{ flash: FlashMessage; categories: Category[]; masterCoa: MasterCoa }>();

const form = useForm({
  code: masterCoa.code,
  name: masterCoa.name,
  category_id: masterCoa.category_id,
});

const onSubmit = (code: string) => {
  form.put(`/mastercoas/${code}`);
};
</script>

<template>
  <AppLayout title="Ubah Master CoA" :flash="flash">
    <form @submit.prevent="onSubmit(masterCoa.code)" class="mx-auto my-8 max-w-sm">
      <div class="mb-5">
        <label for="code" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">CoA Code</label>
        <input
          disabled
          type="text"
          id="code"
          v-model="form.code"
          class="block w-full cursor-not-allowed rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-500 dark:focus:ring-blue-500"
          required
        />
      </div>

      <div v-if="form.errors.code" class="mb-4 rounded-lg bg-red-50 p-4 text-sm text-red-800 dark:bg-gray-800 dark:text-red-400" role="alert">
        {{ form.errors.code }}
      </div>

      <div class="mb-5">
        <label for="name" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">CoA Name</label>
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

      <div class="mb-5">
        <label for="category_id" class="mb-2 block text-sm font-medium text-gray-900 dark:text-white">Select Category</label>
        <select
          v-model="form.category_id"
          id="category_id"
          class="block w-full rounded-lg border border-gray-300 bg-gray-50 p-2.5 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 dark:focus:border-blue-500 dark:focus:ring-blue-500"
        >
          <option v-for="category in categories" :value="category.id">{{ category.name }}</option>
        </select>
      </div>

      <div v-if="form.errors.category_id" class="mb-4 rounded-lg bg-red-50 p-4 text-sm text-red-800 dark:bg-gray-800 dark:text-red-400" role="alert">
        {{ form.errors.category_id }}
      </div>

      <button
        type="submit"
        class="me-2 mb-2 cursor-pointer rounded-lg bg-yellow-400 px-5 py-2.5 text-sm font-medium text-gray-900 hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300 focus:outline-none dark:focus:ring-yellow-900"
      >
        Ubah
      </button>
      <a
        href="/mastercoas"
        class="me-2 mb-2 rounded-lg border border-gray-200 bg-white px-5 py-2.5 text-sm font-medium text-gray-900 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white dark:focus:ring-gray-700"
      >
        Batal
      </a>
    </form>
  </AppLayout>
</template>
