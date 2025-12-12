<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, router } from '@inertiajs/vue3'

const props = defineProps({
  services: Array,
})

function editService(id) {
  router.get(route('services.edit', id))
}
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Services" />

    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Services
      </h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-5xl bg-white shadow p-6 rounded">

        <div class="flex justify-between mb-4">
          <h3 class="font-semibold text-lg">Services List</h3>

          <a
              :href="route('services.create')"
              class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded"
          >
            + Create Service
          </a>
        </div>

        <table class="table-auto w-full text-sm border-collapse text-center">
          <thead class="bg-gray-100">
          <tr>
            <th class="border px-2 py-1">ID</th>
            <th class="border px-2 py-1">Item Name</th>
            <th class="border px-2 py-1">Description</th>
            <th class="border px-2 py-1">Price (€)</th>
            <th class="border px-2 py-1 w-24">Actions</th>
          </tr>
          </thead>

          <tbody>
          <tr
              v-for="srv in services"
              :key="srv.id"
              class="hover:bg-gray-50"
          >
            <td class="border px-2 py-1">{{ srv.id }}</td>
            <td class="border px-2 py-1">{{ srv.item_name }}</td>
            <td class="border px-2 py-1">{{ srv.description }}</td>
            <td class="border px-2 py-1">{{ srv.price }}</td>

            <!-- ACTIONS -->
            <td class="border px-2 py-1">
              <button
                  @click="editService(srv.id)"
                  class="px-3 py-1.5 bg-gray-800 text-white rounded hover:bg-gray-700"
              >
                Edit
              </button>
            </td>
          </tr>

          <tr v-if="!services.length">
            <td colspan="5" class="text-center text-gray-400 py-3">
              No services found
            </td>
          </tr>
          </tbody>
        </table>

      </div>
    </div>
  </AuthenticatedLayout>
</template>
