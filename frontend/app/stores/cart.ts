import { defineStore } from 'pinia'
import type { Product, CartItem, Product as ProductType } from '~/types'

interface CartState {
  items: CartItem[]
  isOpen: boolean
}

export const useCartStore = defineStore('cart', {
  state: (): CartState => ({
    items: [],
    isOpen: false,
  }),

  getters: {
    totalItems: (state): number => {
      return state.items.reduce((sum, item) => sum + item.quantity, 0)
    },

    subtotal: (state): number => {
      return state.items.reduce((sum, item) => {
        const price = item.product.sale_price || item.product.price
        return sum + (price * item.quantity)
      }, 0)
    },

    discount: (state): number => {
      return state.items.reduce((sum, item) => {
        if (item.product.sale_price) {
          return sum + ((item.product.price - item.product.sale_price) * item.quantity)
        }
        return sum
      }, 0)
    },

    total(): number {
      return this.subtotal
    },

    isEmpty: (state): boolean => {
      return state.items.length === 0
    },
  },

  actions: {
    addItem(product: ProductType, quantity: number = 1) {
      const existingItem = this.items.find(item => item.product.id === product.id)
      
      if (existingItem) {
        existingItem.quantity += quantity
      } else {
        this.items.push({ product, quantity })
      }
      
      this.isOpen = true
    },

    removeItem(productId: number) {
      const index = this.items.findIndex(item => item.product.id === productId)
      if (index > -1) {
        this.items.splice(index, 1)
      }
    },

    updateQuantity(productId: number, quantity: number) {
      const item = this.items.find(item => item.product.id === productId)
      if (item) {
        if (quantity <= 0) {
          this.removeItem(productId)
        } else {
          item.quantity = quantity
        }
      }
    },

    clearCart() {
      this.items = []
    },

    toggleCart() {
      this.isOpen = !this.isOpen
    },

    openCart() {
      this.isOpen = true
    },

    closeCart() {
      this.isOpen = false
    },
  },

  persist: {
    storage: typeof window !== 'undefined' ? localStorage : undefined,
    paths: ['items'],
  },
})
