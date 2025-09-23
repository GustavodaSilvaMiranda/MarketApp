<template>
  <div class="min-h-screen bg-gray-100 flex justify-center p-6">
    <div class="bg-white shadow-xl rounded-2xl p-6 w-full max-w-6xl">
      <!-- Header -->
      <div class="flex justify-between items-start mb-6 border-b pb-4">
        <div>
          <h1 class="text-xl font-bold text-gray-800">Market Overview</h1>
          <p class="text-sm text-gray-500 mt-1">{{ marketName }}</p>
        </div>
        <div class="text-sm text-gray-500">
          Last updated: {{ lastUpdated }}
        </div>
      </div>

      <!-- Loading / Error -->
      <div v-if="loading" class="mb-6 text-gray-600">Loading...</div>
      <div v-else-if="error" class="mb-6 text-red-600">{{ error }}</div>

      <!-- Stats cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-gray-50 rounded-xl p-4 text-center">
          <p class="text-sm text-gray-500">Market</p>
          <p class="text-lg font-semibold">{{ marketName }}</p>
        </div>

        <div class="bg-gray-50 rounded-xl p-4 text-center">
          <p class="text-sm text-gray-500">Median sale (latest)</p>
          <p v-if="latestMedianSale != null" class="text-lg font-semibold">
            ${{ Number(latestMedianSale).toLocaleString() }}
          </p>
          <p v-else class="text-sm text-gray-400 italic">No data</p>
        </div>

        <div class="bg-gray-50 rounded-xl p-4 text-center">
          <p class="text-sm text-gray-500">Median $/ft² (sales)</p>
          <p v-if="latestMedianPsf != null" class="text-lg font-semibold">
            ${{ Number(latestMedianPsf).toFixed(2) }}
          </p>
          <p v-else class="text-sm text-gray-400 italic">No data</p>
        </div>

        <div class="bg-gray-50 rounded-xl p-4 text-center">
          <p class="text-sm text-gray-500">Sales (last month)</p>
          <p v-if="lastMonthSales != null" class="text-lg font-semibold">
            {{ Number(lastMonthSales).toLocaleString() }}
          </p>
          <p v-else class="text-sm text-gray-400 italic">No data</p>
        </div>
      </div>

      <!-- Median Sale Price chart -->
      <div class="bg-white rounded-xl border shadow p-6 mb-6">
        <h2 class="text-md font-semibold text-gray-700 mb-4">Median Sale Price (trend)</h2>

        <div v-if="!loading && !error && !hasPricesData" class="text-sm text-gray-400 italic">
          No data available.
        </div>
        <canvas v-else ref="medianChart"></canvas>
      </div>

      <!-- Market Activity chart -->
      <div class="bg-white rounded-xl border shadow p-6">
        <h2 class="text-md font-semibold text-gray-700 mb-4">Market Activity & Inventory</h2>

        <div v-if="!loading && !error && !hasCountsData" class="text-sm text-gray-400 italic">
          No data available.
        </div>
        <canvas v-else ref="activityChart"></canvas>
      </div>
    </div>
  </div>
</template>

<script>
import { onMounted, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import axios from 'axios'
import Chart from 'chart.js/auto'

export default {
  setup() {
    const route = useRoute()
    const id = ref(route.params.id)

    const medianChart = ref(null)
    const activityChart = ref(null)
    let medianChartInstance = null
    let activityChartInstance = null

    const marketName = ref('Loading...')
    const lastUpdated = ref(new Date().toLocaleString())

    const latestMedianSale = ref(null)
    const latestMedianPsf = ref(null)
    const lastMonthSales = ref(null)

    const hasPricesData = ref(false)
    const hasCountsData = ref(false)

    const loading = ref(true)
    const error = ref(null)

    async function loadData() {
      loading.value = true
      error.value = null
      hasPricesData.value = false
      hasCountsData.value = false

      // destruir charts antigos (evita sobrepor quando trocar de ID)
      if (medianChartInstance) {
        medianChartInstance.destroy()
        medianChartInstance = null
      }
      if (activityChartInstance) {
        activityChartInstance.destroy()
        activityChartInstance = null
      }

      try {
        const [countsRes, pricesRes] = await Promise.all([
          axios.get(`/counts/${id.value}`),
          axios.get(`/prices/${id.value}`),
        ])
        console.log(countsRes,pricesRes);

        const counts = countsRes.data?.items || countsRes.data || []
        const prices = pricesRes.data?.items || pricesRes.data || []

        hasPricesData.value = prices.length > 0
        hasCountsData.value = counts.length > 0

        if (!hasPricesData.value && !hasCountsData.value) {
          console.warn('Nenhum dado retornado para o mercado', id.value, { counts, prices })
          marketName.value = `Market ${id.value}`
          lastUpdated.value = new Date().toLocaleString()
          loading.value = false
          return
        }

        marketName.value = `Market ${id.value}`
        lastUpdated.value = new Date().toLocaleString()

        // cards (pega o mais recente — índice 0 — se houver)
        if (hasPricesData.value) {
          const latestPrice = prices[0]
          latestMedianSale.value = latestPrice?.price?.median?.sales ?? null
          latestMedianPsf.value = latestPrice?.price_per_square_foot?.median?.sales ?? null
        } else {
          latestMedianSale.value = null
          latestMedianPsf.value = null
        }

        if (hasCountsData.value) {
          const latestCount = counts[0]
          lastMonthSales.value = latestCount?.sales ?? null
        } else {
          lastMonthSales.value = null
        }

        // Gráfico de preços (se houver prices)
        if (hasPricesData.value && medianChart.value) {
          const labels = prices.map(i => i.date).reverse()
          const medianValues = prices.map(i => i.price?.median?.sales ?? null).reverse()

          medianChartInstance = new Chart(medianChart.value, {
            type: 'line',
            data: {
              labels,
              datasets: [
                {
                  label: 'Median Sale Price',
                  data: medianValues,
                  borderColor: '#3b82f6',
                  backgroundColor: 'rgba(59, 130, 246, 0.1)',
                  fill: true,
                  tension: 0.4,
                },
              ],
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
            },
          })
        }

        // Gráfico de atividade (se houver counts)
        if (hasCountsData.value && activityChart.value) {
          // usar as mesmas labels do prices se ambos existirem; caso contrário, usar labels do counts
          const labels =
            hasPricesData.value
              ? (prices.map(i => i.date).reverse())
              : (counts.map(i => i.date).reverse())

          const sales = counts.map(i => i.sales ?? null).reverse()
          const listings = counts.map(i => i.new_listings_for_sale ?? null).reverse()
          const rentals = counts.map(i => i.new_rental_listings ?? null).reverse()

          activityChartInstance = new Chart(activityChart.value, {
            type: 'line',
            data: {
              labels,
              datasets: [
                {
                  label: 'Sales',
                  data: sales,
                  borderColor: '#06b6d4',
                  backgroundColor: 'rgba(6, 182, 212, 0.1)',
                  tension: 0.4,
                },
                {
                  label: 'New listings for sale',
                  data: listings,
                  borderColor: '#ec4899',
                  backgroundColor: 'rgba(236, 72, 153, 0.1)',
                  tension: 0.4,
                },
                {
                  label: 'New rental listings',
                  data: rentals,
                  borderColor: '#f59e0b',
                  backgroundColor: 'rgba(245, 158, 11, 0.1)',
                  tension: 0.4,
                },
              ],
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
            },
          })
        }
      } catch (e) {
        console.error('Erro ao carregar dados:', e)
        error.value = 'Failed to load market data.'
      } finally {
        loading.value = false
      }
    }

    onMounted(loadData)

    // Caso você navegue entre /market/:id sem recarregar a página
    watch(
      () => route.params.id,
      newId => {
        id.value = newId
        loadData()
      }
    )

    return {
      // state
      marketName,
      lastUpdated,
      latestMedianSale,
      latestMedianPsf,
      lastMonthSales,
      hasPricesData,
      hasCountsData,
      loading,
      error,
      // charts
      medianChart,
      activityChart,
    }
  },
}
</script>

<style scoped>
canvas {
  width: 100% !important;
  height: 350px !important;
}
</style>
