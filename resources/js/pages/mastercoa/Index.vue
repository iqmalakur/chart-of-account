<script setup lang="ts">
import AppLayout from '@/components/AppLayout.vue';
import { FlashMessage } from '@/types/flash';
import { MasterCoa } from '@/types/master-coa';
import { router } from '@inertiajs/vue3';

const { masterCoas, flash } = defineProps<{ masterCoas: MasterCoa[]; flash: FlashMessage }>();

const onDelete = (code: string) => {
  if (confirm('Are you sure?')) {
    router.delete(`/mastercoas/${code}`);
  }
};
</script>

<template>
  <AppLayout title="List Master CoA" :flash="flash">
    <div class="relative overflow-x-auto">
      <table class="w-full text-left text-sm text-gray-500 rtl:text-right dark:text-gray-400">
        <thead class="bg-gray-50 text-xs text-gray-700 uppercase dark:bg-gray-700 dark:text-gray-400">
          <tr>
            <th scope="col" class="px-6 py-3">Code</th>
            <th scope="col" class="px-6 py-3">Name</th>
            <th scope="col" class="px-6 py-3">Category</th>
            <th scope="col" class="px-6 py-3">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="masterCoa in masterCoas" class="border-b border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <td class="px-6 py-4">{{ masterCoa.code }}</td>
            <td class="px-6 py-4">{{ masterCoa.name }}</td>
            <td class="px-6 py-4">{{ masterCoa.category.name }}</td>
            <td class="px-6 py-4">
              <a
                :href="`/mastercoas/${masterCoa.code}`"
                class="me-2 rounded-sm bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900 dark:text-green-300"
              >
                Detail</a
              >
              <a
                :href="`/mastercoas/${masterCoa.code}/edit`"
                class="me-2 rounded-sm bg-yellow-100 px-2.5 py-0.5 text-xs font-medium text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300"
              >
                Edit
              </a>
              <button
                @click="onDelete(masterCoa.code)"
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
        href="/mastercoas/create"
        class="my-5 inline-block rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 focus:outline-none dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
      >
        Tambah Master CoA
      </a>
    </div>
  </AppLayout>
</template>
