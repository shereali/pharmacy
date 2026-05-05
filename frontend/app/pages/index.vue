<script setup lang="ts">
const config = useRuntimeConfig()
const currency = config.public.currency as string

const categories = ref([
  { id: 1, name: 'Medicines', slug: 'medicines', description: 'Prescription & OTC', icon: '💊' },
  { id: 2, name: 'OTC Products', slug: 'otc', description: 'Over the counter', icon: '🧴' },
  { id: 3, name: 'Health & Wellness', slug: 'health', description: 'Vitamins & Supplements', icon: '💪' },
  { id: 4, name: 'Baby Care', slug: 'baby-care', description: 'For little ones', icon: '👶' },
  { id: 5, name: 'Personal Care', slug: 'personal-care', description: 'Skincare & more', icon: '✨' },
  { id: 6, name: 'Medical Devices', slug: 'devices', description: 'Health devices', icon: '🏥' },
  { id: 7, name: 'Herbal Products', slug: 'herbal', description: 'Natural remedies', icon: '🌿' },
  { id: 8, name: 'Sexual Wellness', slug: 'sexual', description: 'Intimate health', icon: '🛡️' },
])

const featuredProducts = ref([
  {
    id: 1,
    name: 'Napa Extra 500mg',
    slug: 'napa-extra-500mg',
    description: 'Fast relief from pain and fever',
    price: 10,
    sale_price: 8,
    category_id: 1,
    manufacturer: 'Beximco',
    generic_name: 'Paracetamol',
    form: 'Tablet',
    stock: 100,
    is_featured: true,
    requires_prescription: false,
  },
  {
    id: 2,
    name: 'Ceptaz 250mg',
    slug: 'ceptaz-250mg',
    description: 'Powerful antibiotic',
    price: 120,
    sale_price: null,
    category_id: 1,
    manufacturer: 'Incepta',
    generic_name: 'Ceftriaxone',
    form: 'Injection',
    stock: 50,
    is_featured: true,
    requires_prescription: true,
  },
  {
    id: 3,
    name: 'Neurobion Forte',
    slug: 'neurobion-forte',
    description: 'Vitamin B complex',
    price: 45,
    sale_price: 38,
    category_id: 3,
    manufacturer: 'Merck',
    generic_name: 'Vitamin B1,B6,B12',
    form: 'Tablet',
    stock: 200,
    is_featured: true,
    requires_prescription: false,
  },
  {
    id: 4,
    name: 'Losectil 20mg',
    slug: 'losectil-20mg',
    description: 'Acid reducer',
    price: 85,
    sale_price: null,
    category_id: 1,
    manufacturer: 'Opsonin',
    generic_name: 'Omeprazole',
    form: 'Capsule',
    stock: 80,
    is_featured: true,
    requires_prescription: false,
  },
])

const formatPrice = (price: number): string => {
  return `${currency} ${price.toFixed(0)}`
}

const addToCart = (product: any) => {
  console.log('Added to cart:', product.name)
}
</script>

<template>
  <div>
    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-blue-50 via-white to-green-50 overflow-hidden">
      <div class="absolute inset-0 opacity-30">
        <div class="absolute top-20 left-10 w-72 h-72 bg-blue-200 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-green-200 rounded-full blur-3xl"></div>
      </div>
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative py-12 lg:py-20">
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">
          <div>
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 rounded-full mb-6">
              <span class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></span>
              <span class="text-sm font-medium text-blue-700">24/7 Trusted Pharmacy</span>
            </div>
            <h1 class="text-4xl lg:text-5xl xl:text-6xl font-bold text-gray-900 leading-tight mb-6">
              Your Health,<br />
              <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-green-600">
                Our Priority
              </span>
            </h1>
            <p class="text-lg text-gray-600 leading-relaxed mb-8 max-w-lg">
              Genuine medicines delivered to your doorstep. Fast, reliable, and trustworthy healthcare service across Bangladesh.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
              <NuxtLink to="/prescription" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all shadow-lg shadow-blue-600/30 hover:shadow-xl hover:shadow-blue-600/40 hover:-translate-y-0.5">
                <span>📄</span>
                Upload Prescription
              </NuxtLink>
              <NuxtLink to="/products" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white hover:bg-gray-50 text-gray-700 font-semibold rounded-xl border border-gray-200 transition-all hover:border-gray-300 hover:-translate-y-0.5">
                <span>🔍</span>
                Browse Medicines
              </NuxtLink>
            </div>

            <div class="flex items-center gap-8 mt-10 pt-10 border-t border-gray-200">
              <div>
                <div class="text-2xl font-bold text-gray-900">50K+</div>
                <div class="text-sm text-gray-500">Happy Customers</div>
              </div>
              <div>
                <div class="text-2xl font-bold text-gray-900">1000+</div>
                <div class="text-sm text-gray-500">Medicines</div>
              </div>
              <div>
                <div class="text-2xl font-bold text-gray-900">24/7</div>
                <div class="text-sm text-gray-500">Support</div>
              </div>
            </div>
          </div>

          <div class="relative hidden lg:block">
            <div class="relative bg-white rounded-3xl shadow-2xl p-8 border border-gray-100">
              <div class="absolute -top-4 -right-4 px-4 py-2 bg-red-500 text-white text-sm font-semibold rounded-xl shadow-lg">
                🏥 Quick Order
              </div>
              <div class="space-y-4">
                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl">
                  <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-2xl">
                    💊
                  </div>
                  <div class="flex-1">
                    <div class="font-medium text-gray-900">Napa Extra</div>
                    <div class="text-sm text-gray-500">৵ 8 • In Stock</div>
                  </div>
                  <button @click="addToCart" class="w-10 h-10 bg-blue-600 hover:bg-blue-700 text-white rounded-xl flex items-center justify-center transition-colors">
                    +
                  </button>
                </div>
                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl">
                  <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-2xl">
                    💪
                  </div>
                  <div class="flex-1">
                    <div class="font-medium text-gray-900">Neurobion</div>
                    <div class="text-sm text-gray-500">৵ 38 • In Stock</div>
                  </div>
                  <button @click="addToCart" class="w-10 h-10 bg-green-600 hover:bg-green-700 text-white rounded-xl flex items-center justify-center transition-colors">
                    +
                  </button>
                </div>
                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl">
                  <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-2xl">
                    💊
                  </div>
                  <div class="flex-1">
                    <div class="font-medium text-gray-900">Losectil</div>
                    <div class="text-sm text-gray-500">৵ 85 • In Stock</div>
                  </div>
                  <button @click="addToCart" class="w-10 h-10 bg-purple-600 hover:bg-purple-700 text-white rounded-xl flex items-center justify-center transition-colors">
                    +
                  </button>
                </div>
              </div>
              <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between">
                <span class="text-gray-500">Quick Total</span>
                <span class="text-xl font-bold text-gray-900">৵ 131</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Trust Badges -->
    <section class="py-8 bg-white border-b border-gray-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center text-2xl">
              🛡️
            </div>
            <div>
              <div class="font-semibold text-gray-900 text-sm">100% Genuine</div>
              <div class="text-xs text-gray-500">Medicines</div>
            </div>
          </div>
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-2xl">
              🚚
            </div>
            <div>
              <div class="font-semibold text-gray-900 text-sm">Fast Delivery</div>
              <div class="text-xs text-gray-500">Across Bangladesh</div>
            </div>
          </div>
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-2xl">
              👨‍⚕️
            </div>
            <div>
              <div class="font-semibold text-gray-900 text-sm">Expert Pharmacists</div>
              <div class="text-xs text-gray-500">Always Ready</div>
            </div>
          </div>
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center text-2xl">
              ⏰
            </div>
            <div>
              <div class="font-semibold text-gray-900 text-sm">24/7 Service</div>
              <div class="text-xs text-gray-500">Any Time</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Categories -->
    <section class="py-16 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10">
          <div>
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-900">Browse Categories</h2>
            <p class="text-gray-500 mt-1">Find the medicine you need</p>
          </div>
          <NuxtLink to="/categories" class="hidden md:flex items-center gap-2 text-blue-600 font-medium hover:text-blue-700 transition-colors">
            View All
            <span>→</span>
          </NuxtLink>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-8 gap-4">
          <NuxtLink 
            v-for="category in categories" 
            :key="category.id"
            :to="`/categories/${category.slug}`"
            class="group bg-white p-4 rounded-2xl border border-gray-100 hover:border-blue-200 hover:shadow-lg hover:shadow-blue-500/10 transition-all"
          >
            <div class="w-12 h-12 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl flex items-center justify-center text-2xl mb-3 group-hover:scale-110 transition-transform">
              {{ category.icon }}
            </div>
            <div class="text-sm font-medium text-gray-900 text-center truncate">{{ category.name }}</div>
            <div class="text-xs text-gray-500 text-center truncate">{{ category.description }}</div>
          </NuxtLink>
        </div>
      </div>
    </section>

    <!-- Featured Products -->
    <section class="py-16 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10">
          <div>
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-900">Featured Medicines</h2>
            <p class="text-gray-500 mt-1">Popular products trusted by customers</p>
          </div>
          <NuxtLink to="/products?featured=true" class="hidden md:flex items-center gap-2 text-blue-600 font-medium hover:text-blue-700 transition-colors">
            View All
            <span>→</span>
          </NuxtLink>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <div 
            v-for="product in featuredProducts" 
            :key="product.id"
            class="group bg-white rounded-2xl border border-gray-100 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-500/10 transition-all"
          >
            <div class="relative p-4">
              <div v-if="product.sale_price" class="absolute top-2 left-2 px-2 py-1 bg-red-500 text-white text-xs font-bold rounded-lg">
                SALE
              </div>
              <div v-if="product.requires_prescription" class="absolute top-2 right-2 px-2 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded-lg">
                Rx Required
              </div>
              <div class="aspect-square bg-gray-50 rounded-xl flex items-center justify-center mb-4">
                <span class="text-6xl">💊</span>
              </div>
              <div class="space-y-2">
                <div class="text-xs text-gray-500">{{ product.manufacturer }}</div>
                <h3 class="font-semibold text-gray-900 line-clamp-2 group-hover:text-blue-600 transition-colors">
                  {{ product.name }}
                </h3>
                <div class="text-xs text-gray-500">{{ product.generic_name }} • {{ product.form }}</div>
                <div class="flex items-center gap-2">
                  <span v-if="product.sale_price" class="text-lg font-bold text-blue-600">
                    {{ formatPrice(product.sale_price) }}
                  </span>
                  <span :class="product.sale_price ? 'text-sm text-gray-400 line-through' : 'text-lg font-bold text-gray-900'">
                    {{ formatPrice(product.price) }}
                  </span>
                </div>
                <button @click="addToCart(product)" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl transition-colors flex items-center justify-center gap-2">
                  <span>🛒</span>
                  Add to Cart
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- AI Recommendations -->
    <section class="py-16 bg-gradient-to-br from-blue-50 via-white to-green-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl shadow-xl shadow-blue-500/10 p-8 lg:p-12">
          <div class="flex items-start gap-4 mb-8">
            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/30 text-2xl">
              ✨
            </div>
            <div>
              <h2 class="text-2xl lg:text-3xl font-bold text-gray-900">AI Health Recommendations</h2>
              <p class="text-gray-500 mt-1">Personalized suggestions based on your health profile</p>
            </div>
          </div>
          <div class="grid md:grid-cols-3 gap-6">
            <div class="p-6 bg-gray-50 rounded-2xl">
              <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-xl mb-4">
                ❤️
              </div>
              <h4 class="font-semibold text-gray-900 mb-2">Heart Health</h4>
              <p class="text-sm text-gray-500 mb-4">Support cardiovascular wellness with our curated supplements</p>
              <NuxtLink to="/products?category=heart-health" class="text-sm font-medium text-blue-600 hover:text-blue-700">
                View Products →
              </NuxtLink>
            </div>
            <div class="p-6 bg-gray-50 rounded-2xl">
              <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center text-xl mb-4">
                🛡️
              </div>
              <h4 class="font-semibold text-gray-900 mb-2">Immunity Boost</h4>
              <p class="text-sm text-gray-500 mb-4">Strengthen your body's natural defenses</p>
              <NuxtLink to="/products?category=immunity" class="text-sm font-medium text-blue-600 hover:text-blue-700">
                View Products →
              </NuxtLink>
            </div>
            <div class="p-6 bg-gray-50 rounded-2xl">
              <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center text-xl mb-4">
                😴
              </div>
              <h4 class="font-semibold text-gray-900 mb-2">Sleep & Stress</h4>
              <p class="text-sm text-gray-500 mb-4">Natural solutions for better rest</p>
              <NuxtLink to="/products?category=sleep-stress" class="text-sm font-medium text-blue-600 hover:text-blue-700">
                View Products →
              </NuxtLink>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Offers Banner -->
    <section class="py-12 bg-red-500">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
          <div class="text-white">
            <h2 class="text-2xl lg:text-3xl font-bold">Flat 20% Off on First Order</h2>
            <p class="text-red-100 mt-1">Use code: FIRST20 • Minimum order ৵ 500</p>
          </div>
          <NuxtLink to="/products" class="inline-flex items-center justify-center px-6 py-3.5 bg-white hover:bg-gray-50 text-red-600 font-semibold rounded-xl transition-colors">
            Shop Now
            <span class="ml-2">→</span>
          </NuxtLink>
        </div>
      </div>
    </section>

    <!-- Health Tips -->
    <section class="py-16 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10">
          <div>
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-900">Health Tips & Blog</h2>
            <p class="text-gray-500 mt-1">Latest health news and advice</p>
          </div>
          <NuxtLink to="/blog" class="hidden md:flex items-center gap-2 text-blue-600 font-medium hover:text-blue-700 transition-colors">
            View All
            <span>→</span>
          </NuxtLink>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
          <article class="group bg-gray-50 rounded-2xl overflow-hidden hover:shadow-lg transition-shadow">
            <div class="aspect-video bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center text-5xl">
              📄
            </div>
            <div class="p-6">
              <div class="text-xs text-blue-600 font-medium mb-2">Health Tips</div>
              <h3 class="font-semibold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">
                Understanding Common Cold vs Flu
              </h3>
              <p class="text-sm text-gray-500 mb-4 line-clamp-2">
                Learn the key differences between common cold and influenza symptoms...
              </p>
              <NuxtLink to="/blog/cold-vs-flu" class="text-sm font-medium text-blue-600 hover:text-blue-700">
                Read More →
              </NuxtLink>
            </div>
          </article>
          <article class="group bg-gray-50 rounded-2xl overflow-hidden hover:shadow-lg transition-shadow">
            <div class="aspect-video bg-gradient-to-br from-green-100 to-green-200 flex items-center justify-center text-5xl">
              ❤️
            </div>
            <div class="p-6">
              <div class="text-xs text-green-600 font-medium mb-2">Wellness</div>
              <h3 class="font-semibold text-gray-900 mb-2 group-hover:text-green-600 transition-colors">
                5 Ways to Boost Your Immunity
              </h3>
              <p class="text-sm text-gray-500 mb-4 line-clamp-2">
                Simple lifestyle changes that can strengthen your immune system...
              </p>
              <NuxtLink to="/blog/boost-immunity" class="text-sm font-medium text-green-600 hover:text-green-700">
                Read More →
              </NuxtLink>
            </div>
          </article>
          <article class="group bg-gray-50 rounded-2xl overflow-hidden hover:shadow-lg transition-shadow">
            <div class="aspect-video bg-gradient-to-br from-purple-100 to-purple-200 flex items-center justify-center text-5xl">
              🧪
            </div>
            <div class="p-6">
              <div class="text-xs text-purple-600 font-medium mb-2">Medicine Guide</div>
              <h3 class="font-semibold text-gray-900 mb-2 group-hover:text-purple-600 transition-colors">
                How to Store Medicines Properly
              </h3>
              <p class="text-sm text-gray-500 mb-4 line-clamp-2">
                Essential tips for maintaining medicine efficacy and safety...
              </p>
              <NuxtLink to="/blog/store-medicines" class="text-sm font-medium text-purple-600 hover:text-purple-700">
                Read More →
              </NuxtLink>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Emergency Quick Order -->
    <section class="py-16 bg-gray-900">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-red-600 to-red-500 rounded-3xl p-8 lg:p-12 flex flex-col md:flex-row items-center justify-between gap-8">
          <div class="text-white">
            <div class="flex items-center gap-2 mb-4">
              <span class="text-2xl">⚠️</span>
              <span class="font-semibold">Emergency Order</span>
            </div>
            <h2 class="text-2xl lg:text-3xl font-bold mb-2">Need Urgent Medicine?</h2>
            <p class="text-red-100">Get priority delivery for essential medicines within 2 hours</p>
          </div>
          <a href="tel:+8801234567890" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white hover:bg-gray-50 text-red-600 font-bold rounded-xl transition-colors text-lg">
            <span>📞</span>
            Call Now: +880 1234 567890
          </a>
        </div>
      </div>
    </section>
  </div>
</template>
