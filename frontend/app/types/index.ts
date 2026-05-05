export interface Product {
  id: number
  name: string
  slug: string
  description: string
  price: number
  sale_price: number | null
  category_id: number
  manufacturer: string
  generic_name: string
  form: string
  dosage: string | null
  side_effects: string | null
  stock: number
  is_featured: boolean
  requires_prescription: boolean
  image: string | null
  images: string[] | null
  category?: Category
  created_at: string
  updated_at: string
  discount_percentage?: number | null
  is_in_stock?: boolean
}

export interface Category {
  id: number
  name: string
  slug: string
  description: string | null
  icon: string | null
  parent_id: number | null
  is_active: boolean
  order: number
  children?: Category[]
  products?: Product[]
  product_count?: number
}

export interface User {
  id: number
  name: string
  email: string
  phone: string
  address: string | null
  avatar: string | null
  created_at: string
}

export interface Order {
  id: number
  order_number: string
  subtotal: number
  shipping_cost: number
  discount: number
  total: number
  shipping_address: string
  shipping_phone: string
  shipping_name: string | null
  notes: string | null
  payment_method: string
  payment_status: string
  status: string
  tracking_number: string | null
  created_at: string
  items?: OrderItem[]
  user?: User
}

export interface OrderItem {
  id: number
  order_id: number
  product_id: number
  product_name: string
  product_image: string | null
  price: number
  quantity: number
  subtotal: number
  product?: Product
}

export interface Prescription {
  id: number
  user_id: number
  order_id: number | null
  file_path: string
  notes: string | null
  status: 'pending' | 'verified' | 'rejected'
  rejection_reason: string | null
  verified_at: string | null
  created_at: string
}

export interface Review {
  id: number
  product_id: number
  user_id: number
  rating: number
  comment: string
  is_verified: boolean
  created_at: string
  user?: User
}

export interface CartItem {
  product: Product
  quantity: number
}

export interface ApiResponse<T> {
  success: boolean
  data: T
  message?: string
  errors?: Record<string, string[]>
}

export interface PaginatedResponse<T> {
  data: T[]
  current_page: number
  last_page: number
  per_page: number
  total: number
  from: number | null
  to: number | null
}

export interface SearchResult {
  products: Product[]
  categories: Category[]
  suggestions: string[]
}

export interface OrderStatus {
  status: string
  label: string
  description: string
  timestamp: string
}
