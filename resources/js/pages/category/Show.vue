<script setup lang="ts">
import AppLayout from '@/components/AppLayout.vue';
import { Category } from '@/types/category';
import { router } from '@inertiajs/vue3';

const { category } = defineProps<{ category: Category }>();

const onDelete = (id: number) => {
  if (confirm('Are you sure?')) {
    router.delete(`/categories/${id}`);
  }
};
</script>

<template>
  <AppLayout title="Detail Master CoA" :flash="{}">
    <div class="mx-auto my-8 max-w-md">
      <div class="flex justify-end">
        <a
          href="/categories"
          class="mb-3 inline-block rounded-lg border border-gray-200 bg-white px-5 py-2.5 text-sm font-medium text-gray-900 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white dark:focus:ring-gray-700"
        >
          Kembali
        </a>
      </div>
      <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-left text-sm text-gray-700 rtl:text-right dark:text-gray-400">
          <tbody>
            <tr class="border-b border-gray-200 dark:border-gray-700">
              <td scope="row" class="bg-gray-50 px-6 py-4 font-medium whitespace-nowrap text-gray-900 dark:bg-gray-800 dark:text-white">
                Category Id
              </td>
              <td class="px-6 py-4">{{ category.id }}</td>
            </tr>
            <tr class="border-b border-gray-200 dark:border-gray-700">
              <td scope="row" class="bg-gray-50 px-6 py-4 font-medium whitespace-nowrap text-gray-900 dark:bg-gray-800 dark:text-white">
                Category Name
              </td>
              <td class="px-6 py-4">{{ category.name }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="mt-5">
        <a
          :href="`/categories/${category.id}/edit`"
          class="me-2 mb-2 inline-block rounded-lg bg-yellow-400 px-5 py-2.5 text-sm font-medium text-gray-900 hover:bg-yellow-500 focus:ring-4 focus:ring-yellow-300 focus:outline-none dark:focus:ring-yellow-900"
        >
          Ubah
        </a>
        <button
          type="button"
          @click="onDelete(category.id)"
          class="me-2 mb-2 cursor-pointer rounded-lg bg-red-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-red-800 focus:ring-4 focus:ring-red-300 focus:outline-none dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900"
        >
          Hapus
        </button>
      </div>
    </div>
  </AppLayout>
</template>
