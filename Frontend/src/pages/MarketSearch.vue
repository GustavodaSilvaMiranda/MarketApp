<template>
  <div class="min-h-screen bg-gray-100 flex flex-col items-center justify-center px-4">
    <!-- Icon -->
    <CurrencyDollarIcon class="w-20 h-20 text-emerald-700 mb-4" />

    <!-- Title -->
    <h1 class="text-3xl font-bold text-gray-800 mb-8">
      Market Search
    </h1>

    <!-- Search box -->
    <div class="w-full max-w-lg relative">
      <input
        v-model="q"
        @input="onInput"
        type="text"
        placeholder="Type a market name..."
        class="w-full px-4 py-3 rounded-xl border border-gray-300 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
      />

      <!-- Loading spinner -->
      <div v-if="loading" class="absolute right-3 top-3 text-blue-500 animate-spin">
        ⏳
      </div>

      <!-- Suggestions dropdown -->
      <ul
        v-if="suggestions.length"
        class="absolute w-full bg-white border border-gray-200 mt-1 rounded-xl shadow-lg max-h-60 overflow-y-auto z-10"
      >
        <li
        v-for="s in suggestions"
        :key="s.parcl_id"
        class="px-4 py-2 hover:bg-blue-50 cursor-pointer transition"
        @click="go(s.parcl_id)"
        >
        <div class="flex flex-col">
            <span class="font-medium text-gray-800">{{ s.name }}</span>
            <span class="text-sm text-gray-500">
            {{ s.country }} 
            <span v-if="s.region">- {{ s.region }}</span>
            </span>
        </div>
        </li>
      </ul>
    </div>

    <!-- Messages -->
    <div v-if="error" class="mt-4 text-red-600 font-medium">
      {{ error }}
    </div>
    <div v-else-if="!loading && !suggestions.length && q.length > 2" class="mt-4 text-gray-500">
      No results found
    </div>
  </div>
</template>

<script>
/**
 * MarketSearch
 * - Debounced autocomplete that calls our Laravel proxy:
 *   GET /api/search-markets?q=<term>
 * - We never call Parcl directly from the browser (keep API key secret).
 */

import { ref } from 'vue'
import { useRouter } from 'vue-router'
import debounce from 'lodash/debounce'
import axios from 'axios'
import { CurrencyDollarIcon } from '@heroicons/vue/24/solid'

export default {
  name: 'MarketSearch',
  components: { CurrencyDollarIcon },
  setup() {
    const q = ref('')
    const suggestions = ref([])
    const loading = ref(false)
    const error = ref(null)
    const router = useRouter()
    

    // You can set a global axios baseURL if you prefer.
    // Here we call relative /api so it works in dev and prod.
    const fetchSuggestions = debounce(async (term) => {
      if (!term) {
        suggestions.value = []
        return
      }
      loading.value = true
      error.value = null
      try {
        const res = await axios.get('/search', { params: { query: term } })
        suggestions.value = res.data?.items || res.data || []
        console.log(suggestions);
      } catch (err) {
        error.value = err?.response?.data?.error || err.message || 'Request failed'
      } finally {
        loading.value = false
      }
    }, 300)

    function onInput() {
      fetchSuggestions(q.value)
    }

    function go(id) {
      router.push(`/market/${id}`)
    }

    return { q, suggestions, loading, error, onInput, go }
  },
}
</script>

