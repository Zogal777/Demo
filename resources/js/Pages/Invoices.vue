<script setup>
import { ref } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, router, Link } from '@inertiajs/vue3'

const props = defineProps({
  invoices: Array,
  filters: Object,
})

const filters = ref({
  client: props.filters?.client ?? '',
  company: props.filters?.company ?? '',
  invoice_date: props.filters?.invoice_date ?? '',
})

function search() {
  router.get(route('invoices.index'), filters.value, {
    preserveState: true,
    replace: true,
  })
}

function reset() {
  filters.value = {
    client: '',
    company: '',
    invoice_date: '',
  }
  search()
}

/* ===== ACTIONS ===== */
function downloadPdf(id) {
  window.open(route('invoices.pdf', id), '_blank')
}

/* ===== TOTALS ===== */
function totalWithout(invoice) {
  return invoice.items?.reduce(
      (sum, i) => sum + i.price * i.quantity,
      0
  ) || 0
}

function totalPvn(invoice) {
  return invoice.items?.reduce(
      (sum, i) => sum + i.price * i.quantity * (i.pvn / 100),
      0
  ) || 0
}

function totalWith(invoice) {
  return totalWithout(invoice) + totalPvn(invoice)
}
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Invoices" />

    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Invoices
      </h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-6xl bg-white p-6 shadow rounded">

        <!-- HEADER -->
        <div class="flex justify-between mb-4">
          <h3 class="font-semibold text-lg">Invoice List</h3>

          <Link
              :href="route('invoices.create')"
              class="bg-gray-800 hover:bg-gray-700 text-white px-3 py-1.5 rounded"
          >
            + Create Invoice
          </Link>
        </div>

        <!-- SEARCH -->
        <div class="flex gap-3 mb-4">
          <input
              v-model="filters.company"
              @input="search"
              placeholder="Company"
              class="border rounded px-2 py-1 text-sm w-40"
          />

          <input
              v-model="filters.client"
              @input="search"
              placeholder="Client"
              class="border rounded px-2 py-1 text-sm w-40"
          />

          <input
              type="date"
              v-model="filters.invoice_date"
              @change="search"
              class="border rounded px-2 py-1 text-sm"
          />

          <button
              @click="reset"
              class="px-3 py-1 text-sm bg-gray-200 rounded hover:bg-gray-300"
          >
            Reset
          </button>
        </div>

        <!-- TABLE -->
        <table class="table-auto w-full text-sm border-collapse text-center">
          <thead class="bg-gray-100">
          <tr>
            <th class="border px-2 py-1">ID</th>
            <th class="border px-2 py-1">Company</th>
            <th class="border px-2 py-1">Client</th>
            <th class="border px-2 py-1">Invoice Date</th>
            <th class="border px-2 py-1">Payment Date</th>
            <th class="border px-2 py-1">Sum</th>
            <th class="border px-2 py-1">PVN</th>
            <th class="border px-2 py-1">Total</th>
            <th class="border px-2 py-1 w-40">Actions</th>
          </tr>
          </thead>

          <tbody>
          <tr
              v-for="inv in invoices"
              :key="inv.id"
              class="hover:bg-gray-50"
          >
            <td class="border px-2 py-1">{{ inv.id }}</td>
            <td class="border px-2 py-1">{{ inv.company_name }}</td>
            <td class="border px-2 py-1">{{ inv.client_name }}</td>
            <td class="border px-2 py-1">{{ inv.invoice_date }}</td>
            <td class="border px-2 py-1">{{ inv.payment_date }}</td>

            <td class="border px-2 py-1">
              {{ totalWithout(inv).toFixed(2) }} €
            </td>

            <td class="border px-2 py-1">
              {{ totalPvn(inv).toFixed(2) }} €
            </td>

            <td class="border px-2 py-1 font-semibold">
              {{ totalWith(inv).toFixed(2) }} €
            </td>

            <!-- ACTIONS -->
            <td class="border px-2 py-1">
              <div class="flex justify-center gap-2">

                <button
                    @click="downloadPdf(inv.id)"
                    class="px-3 py-1.5 bg-blue-600 text-white rounded hover:bg-blue-500"
                >
                  PDF
                </button>

                <Link
                    :href="route('invoices.edit', inv.id)"
                    class="px-3 py-1.5 bg-gray-800 text-white rounded hover:bg-gray-700"
                >
                  Edit
                </Link>

              </div>
            </td>
          </tr>

          <tr v-if="!invoices.length">
            <td colspan="9" class="text-center py-4 text-gray-400">
              No invoices found
            </td>
          </tr>
          </tbody>
        </table>

      </div>
    </div>
  </AuthenticatedLayout>
</template>
