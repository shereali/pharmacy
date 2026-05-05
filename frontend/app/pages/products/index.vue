<template>
  <div>
    <section class="bg-gradient-to-r from-blue-600 to-blue-700 py-12">
      <div class="max-w-7xl mx-auto px-4">
        <h1 class="text-3xl font-bold text-white">All Products</h1>
        <p class="text-blue-100 mt-2">Browse medicines and health products</p>
      </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 py-8">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div v-for="product in products" :key="product.id" class="bg-white rounded-2xl border border-gray-200 hover:shadow-xl transition-all">
          <div class="p-4">
            <div class="aspect-square bg-gray-50 rounded-xl flex items-center justify-center mb-4">
              <span class="text-6xl">💊</span>
            </div>
            <div class="text-xs text-gray-500">{{ product.manufacturer }}</div>
            <h3 class="font-semibold text-gray-900">{{ product.name }}</h3>
            <div class="flex items-center gap-2 mt-2">
              <span class="text-lg font-bold text-blue-600">৵ {{ product.sale_price || product.price }}</span>
            </div>
            <button class="w-full py-2.5 bg-blue-600 text-white font-medium rounded-xl mt-4 hover:bg-blue-700">
              Add to Cart
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const products = ref([
  { id: 1, name: 'Napa Extra 500mg', manufacturer: 'Beximco', price: 10, sale_price: 8 },
  { id: 2, name: 'Ceptaz 250mg', manufacturer: 'Incepta', price: 120, sale_price: null },
  { id: 3, name: 'Neurobion Forte', manufacturer: 'Merck', price: 45, sale_price: 38 },
])
</script>
