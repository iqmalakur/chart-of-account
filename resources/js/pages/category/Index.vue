<script setup lang="ts">
import AppLayout from '@/components/AppLayout.vue';
import { Category } from '@/types/category';
import { FlashMessage } from '@/types/flash';
import { router } from '@inertiajs/vue3';

const { categories, flash } = defineProps<{ categories: Category[]; flash: FlashMessage }>();

const onDelete = (id: number) => {
  if (confirm('Are you sure?')) {
    router.delete(`/categories/${id}`);
  }
};
</script>

<template>
  <AppLayout title="List Category" :flash="flash">
    <div class="relative overflow-x-auto">
      <table class="w-full text-left text-sm text-gray-500 rtl:text-right dark:text-gray-400">
        <thead class="bg-gray-50 text-xs text-gray-700 uppercase dark:bg-gray-700 dark:text-gray-400">
          <tr>
            <th scope="col" class="px-6 py-3">Id</th>
            <th scope="col" class="px-6 py-3">Name</th>
            <th scope="col" class="px-6 py-3">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="category in categories" class="border-b border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <td class="px-6 py-4">{{ category.id }}</td>
            <td class="px-6 py-4">{{ category.name }}</td>
            <td class="px-6 py-4">
              <a
                :href="`/categories/${category.id}`"
                class="me-2 rounded-sm bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-300"
              >
                Detail
              </a>
              <a
                :href="`/categories/${category.id}/edit`"
                class="me-2 rounded-sm bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300"
              >
                Edit
              </a>
              <button
                @click="onDelete(category.id)"
                class="me-2 cursor-pointer rounded-sm bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800 dark:bg-red-900 dark:text-red-300"
              >
                Delete
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="flex justify-end">
      <a
        href="/categories/create"
        class="my-5 inline-block rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 focus:outline-none dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
      >
        Tambah Category
      </a>
    </div>
  </AppLayout>
</template>
