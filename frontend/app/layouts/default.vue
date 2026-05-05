<template>
  <div class="min-h-screen flex flex-col bg-white">
    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">
          <NuxtLink to="/" class="flex items-center gap-2 shrink-0">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg shadow-blue-500/30">
              <span class="text-white font-bold text-lg">P</span>
            </div>
            <span class="text-xl font-bold text-gray-900 hidden sm:block">
              Pharma<span class="text-blue-600">Express</span>
            </span>
          </NuxtLink>

          <div class="hidden lg:flex flex-1 max-w-xl mx-8">
            <div class="relative w-full">
              <input 
                type="search" 
                placeholder="Search medicines, health products..." 
                class="w-full h-12 pl-12 pr-24 rounded-xl border border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-300 focus:ring-2 focus:ring-blue-100 transition-all outline-none"
              />
              <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              <button class="absolute right-2 top-1/2 -translate-y-1/2 h-8 px-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                Search
              </button>
            </div>
          </div>

          <nav class="flex items-center gap-2">
            <NuxtLink to="/prescription" class="hidden md:flex items-center gap-2 px-4 py-2.5 bg-red-50 hover:bg-red-100 border border-red-200 rounded-xl transition-colors">
              <span class="text-red-600">📄</span>
              <span class="text-sm font-medium text-red-700">Upload Rx</span>
            </NuxtLink>

            <NuxtLink to="/cart" class="p-3 rounded-xl hover:bg-gray-100 transition-colors relative">
              <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
            </NuxtLink>

            <NuxtLink to="/user/dashboard" class="p-3 rounded-xl hover:bg-gray-100 transition-colors">
              <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </NuxtLink>
          </nav>
        </div>

        <div class="hidden lg:flex items-center gap-6 pb-4">
          <div class="relative group">
            <button class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors py-2">
              <span>📦</span>
              Categories
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
          </div>

          <NuxtLink to="/products?featured=true" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors">
            Featured
          </NuxtLink>
          <NuxtLink to="/products?sale=true" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors">
            Sale
          </NuxtLink>
          <NuxtLink to="/orders" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors">
            Track Order
          </NuxtLink>
          <NuxtLink to="/blog" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors">
            Health Tips
          </NuxtLink>
          <NuxtLink to="/contact" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors">
            Contact
          </NuxtLink>
        </div>
      </div>
    </header>

    <main class="flex-1">
      <slot />
    </main>

    <footer class="bg-gray-900 text-white mt-auto">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12">
          <div>
            <NuxtLink to="/" class="flex items-center gap-2 mb-6">
              <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center">
                <span class="text-white font-bold text-lg">P</span>
              </div>
              <span class="text-xl font-bold">Pharma<span class="text-blue-400">Express</span></span>
            </NuxtLink>
            <p class="text-gray-400 text-sm leading-relaxed mb-6">
              Your trusted online pharmacy in Bangladesh. Genuine medicines, fast delivery, 24/7 customer support.
            </p>
          </div>

          <div>
            <h4 class="font-semibold mb-6">Quick Links</h4>
            <ul class="space-y-3">
              <li><NuxtLink to="/products" class="text-gray-400 hover:text-white transition-colors text-sm">All Products</NuxtLink></li>
              <li><NuxtLink to="/categories" class="text-gray-400 hover:text-white transition-colors text-sm">Categories</NuxtLink></li>
              <li><NuxtLink to="/prescription" class="text-gray-400 hover:text-white transition-colors text-sm">Upload Prescription</NuxtLink></li>
              <li><NuxtLink to="/orders" class="text-gray-400 hover:text-white transition-colors text-sm">Track Order</NuxtLink></li>
            </ul>
          </div>

          <div>
            <h4 class="font-semibold mb-6">Customer Service</h4>
            <ul class="space-y-3">
              <li><NuxtLink to="/contact" class="text-gray-400 hover:text-white transition-colors text-sm">Contact Us</NuxtLink></li>
              <li><NuxtLink to="/faq" class="text-gray-400 hover:text-white transition-colors text-sm">FAQs</NuxtLink></li>
              <li><NuxtLink to="/shipping" class="text-gray-400 hover:text-white transition-colors text-sm">Shipping Info</NuxtLink></li>
              <li><NuxtLink to="/returns" class="text-gray-400 hover:text-white transition-colors text-sm">Return Policy</NuxtLink></li>
            </ul>
          </div>

          <div>
            <h4 class="font-semibold mb-6">Contact Info</h4>
            <ul class="space-y-4">
              <li class="flex items-start gap-3">
                <span class="text-blue-400">📍</span>
                <span class="text-gray-400 text-sm">123 Pharmacy Street, Dhaka 1205, Bangladesh</span>
              </li>
              <li class="flex items-center gap-3">
                <span class="text-blue-400">📞</span>
                <span class="text-gray-400 text-sm">+880 1234 567890</span>
              </li>
              <li class="flex items-center gap-3">
                <span class="text-blue-400">✉️</span>
                <span class="text-gray-400 text-sm">support@pharmaexpress.com</span>
              </li>
            </ul>
          </div>
        </div>

        <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row items-center justify-between gap-4">
          <p class="text-gray-500 text-sm">&copy; 2026 PharmaExpress. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>
</template>
