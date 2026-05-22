<template>
  <div class="min-h-screen bg-gray-50 p-6">
    <div class="max-w-5xl mx-auto">

      <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Active Orders</h1>
        <button
          @click="fetchOrders"
          :disabled="loading"
          class="flex items-center gap-2 px-4 py-2 text-sm bg-gray-800 text-white rounded-lg hover:bg-gray-700 disabled:opacity-50 transition"
        >
          <span :class="{ 'animate-spin': loading }">↻</span>
          Refresh
        </button>
      </div>

      <!-- Status counts -->
      <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-lg p-4 border border-gray-200 text-center">
          <div class="text-2xl font-bold text-yellow-600">{{ counts.pending }}</div>
          <div class="text-sm text-gray-500 mt-1">Pending</div>
        </div>
        <div class="bg-white rounded-lg p-4 border border-gray-200 text-center">
          <div class="text-2xl font-bold text-blue-600">{{ counts.assigned }}</div>
          <div class="text-sm text-gray-500 mt-1">Assigned</div>
        </div>
        <div class="bg-white rounded-lg p-4 border border-gray-200 text-center">
          <div class="text-2xl font-bold text-green-600">{{ counts.in_progress }}</div>
          <div class="text-sm text-gray-500 mt-1">In Progress</div>
        </div>
      </div>

      <!-- Error banner -->
      <div v-if="error" class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
        {{ error }}
      </div>

      <!-- Orders table -->
      <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <div v-if="loading && orders.length === 0" class="p-12 text-center text-gray-400">
          Loading orders...
        </div>

        <div v-else-if="orders.length === 0" class="p-12 text-center text-gray-400">
          No active orders at the moment.
        </div>

        <table v-else class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">#</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Driver</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Created</th>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-for="order in orders" :key="order.id" class="hover:bg-gray-50 transition">
              <td class="px-4 py-3 text-sm text-gray-500">{{ order.id }}</td>
              <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ order.customer_name }}</td>
              <td class="px-4 py-3">
                <span :class="statusClass(order.status)" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                  {{ order.status_label }}
                </span>
              </td>
              <td class="px-4 py-3 text-sm text-gray-600">
                <span v-if="order.driver">{{ order.driver.name }}</span>
                <span v-else class="text-gray-300 italic">—</span>
              </td>
              <td class="px-4 py-3 text-sm text-gray-400">{{ formatDate(order.created_at) }}</td>
              <td class="px-4 py-3">
                <button
                  v-if="order.status === 'pending'"
                  @click="assignOrder(order)"
                  :disabled="assigning === order.id"
                  class="px-3 py-1.5 text-xs font-medium bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50 transition"
                >
                  {{ assigning === order.id ? 'Assigning…' : 'Assign' }}
                </button>
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Pagination -->
        <div v-if="meta.last_page > 1" class="flex items-center justify-between px-4 py-3 border-t border-gray-200">
          <span class="text-sm text-gray-500">
            Page {{ meta.current_page }} of {{ meta.last_page }} ({{ meta.total }} orders)
          </span>
          <div class="flex gap-2">
            <button
              @click="changePage(meta.current_page - 1)"
              :disabled="meta.current_page <= 1"
              class="px-3 py-1 text-sm border border-gray-300 rounded-md disabled:opacity-40 hover:bg-gray-50"
            >← Prev</button>
            <button
              @click="changePage(meta.current_page + 1)"
              :disabled="meta.current_page >= meta.last_page"
              class="px-3 py-1 text-sm border border-gray-300 rounded-md disabled:opacity-40 hover:bg-gray-50"
            >Next →</button>
          </div>
        </div>
      </div>

      <!-- Toast notification -->
      <transition name="fade">
        <div
          v-if="toast.visible"
          :class="toast.type === 'success' ? 'bg-green-600' : 'bg-red-600'"
          class="fixed bottom-6 right-6 text-white px-5 py-3 rounded-lg shadow-lg text-sm max-w-sm"
        >
          {{ toast.message }}
        </div>
      </transition>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'

const orders  = ref([])
const loading = ref(false)
const error   = ref(null)
const assigning = ref(null)
const currentPage = ref(1)
const meta = ref({ current_page: 1, per_page: 20, total: 0, last_page: 1 })
const toast = ref({ visible: false, message: '', type: 'success' })

const counts = computed(() => ({
  pending:     orders.value.filter(o => o.status === 'pending').length,
  assigned:    orders.value.filter(o => o.status === 'assigned').length,
  in_progress: orders.value.filter(o => o.status === 'in_progress').length,
}))

async function fetchOrders() {
  loading.value = true
  error.value   = null
  try {
    const { data } = await axios.get('/api/orders/active', {
      params: { page: currentPage.value },
    })
    orders.value = data.data
    meta.value   = data.meta
  } catch (e) {
    error.value = 'Failed to load orders. Please refresh.'
  } finally {
    loading.value = false
  }
}

async function assignOrder(order) {
  assigning.value = order.id
  try {
    const { data } = await axios.post(`/api/orders/${order.id}/assign`)
    const idx = orders.value.findIndex(o => o.id === order.id)
    if (idx !== -1) orders.value[idx] = data.data
    showToast(`Order #${order.id} assigned to ${data.data.driver?.name ?? 'a driver'}.`, 'success')
  } catch (e) {
    const msg = e.response?.data?.message ?? 'Assignment failed. Please try again.'
    showToast(msg, 'error')
  } finally {
    assigning.value = null
  }
}

function changePage(page) {
  currentPage.value = page
  fetchOrders()
}

function statusClass(status) {
  return {
    pending:     'bg-yellow-100 text-yellow-800',
    assigned:    'bg-blue-100 text-blue-800',
    in_progress: 'bg-green-100 text-green-800',
  }[status] ?? 'bg-gray-100 text-gray-800'
}

function formatDate(iso) {
  return new Date(iso).toLocaleString('en-GB', { dateStyle: 'short', timeStyle: 'short' })
}

function showToast(message, type) {
  toast.value = { visible: true, message, type }
  setTimeout(() => { toast.value.visible = false }, 4000)
}

onMounted(fetchOrders)
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.3s ease; }
.fade-enter-from, .fade-leave-to       { opacity: 0; }
</style>
