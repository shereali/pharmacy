# Pharmacy eCommerce - Design System & Architecture Specification

## Project Overview
- **Project Name**: PharmaExpress (Bangladesh Pharmacy Platform)
- **Tech Stack**: Laravel 13 API + Nuxt 4
- **Design Style**: Modern, minimal, premium SaaS + eCommerce hybrid

---

## 1. Design System

### 1.1 Color Palette

```css
:root {
  /* Primary - Medical Trust Blue */
  --color-primary-50: #eff6ff;
  --color-primary-100: #dbeafe;
  --color-primary-200: #bfdbfe;
  --color-primary-300: #93c5fd;
  --color-primary-400: #60a5fa;
  --color-primary-500: #3b82f6;
  --color-primary-600: #2563eb;
  --color-primary-700: #1d4ed8;
  --color-primary-800: #1e40af;
  --color-primary-900: #1e3a8a;

  /* Secondary - Health Green */
  --color-success-50: #f0fdf4;
  --color-success-100: #dcfce7;
  --color-success-200: #bbf7d0;
  --color-success-300: #86efac;
  --color-success-400: #4ade80;
  --color-success-500: #22c55e;
  --color-success-600: #16a34a;
  --color-success-700: #15803d;
  --color-success-800: #166534;
  --color-success-900: #14532d;

  /* Accent - Emergency Red */
  --color-accent-500: #ef4444;
  --color-accent-600: #dc2626;

  /* Neutral - Soft Grays */
  --color-gray-50: #fafafa;
  --color-gray-100: #f4f4f5;
  --color-gray-200: #e4e4e7;
  --color-gray-300: #d4d4d8;
  --color-gray-400: #a1a1aa;
  --color-gray-500: #71717a;
  --color-gray-600: #52525b;
  --color-gray-700: #3f3f46;
  --color-gray-800: #27272a;
  --color-gray-900: #18181b;

  /* Background */
  --bg-primary: #ffffff;
  --bg-secondary: #f8fafc;
  --bg-glass: rgba(255, 255, 255, 0.8);

  /* Text */
  --text-primary: #1e293b;
  --text-secondary: #64748b;
  --text-muted: #94a3b8;
}
```

### 1.2 Typography

```css
/* Font Family */
--font-display: 'Plus Jakarta Sans', system-ui, sans-serif;
--font-body: 'Inter', system-ui, sans-serif;
--font-bengali: 'Hind Siliguri', system-ui, sans-serif;

/* Font Sizes */
--text-xs: 0.75rem;     /* 12px */
--text-sm: 0.875rem;    /* 14px */
--text-base: 1rem;      /* 16px */
--text-lg: 1.125rem;    /* 18px */
--text-xl: 1.25rem;     /* 20px */
--text-2xl: 1.5rem;     /* 24px */
--text-3xl: 1.875rem;   /* 30px */
--text-4xl: 2.25rem;    /* 36px */
--text-5xl: 3rem;       /* 48px */

/* Font Weights */
--font-normal: 400;
--font-medium: 500;
--font-semibold: 600;
--font-bold: 700;

/* Line Heights */
--leading-tight: 1.25;
--leading-normal: 1.5;
--leading-relaxed: 1.625;
```

### 1.3 Spacing System (8px Grid)

```css
--space-1: 0.25rem;   /* 4px */
--space-2: 0.5rem;    /* 8px */
--space-3: 0.75rem;   /* 12px */
--space-4: 1rem;      /* 16px */
--space-5: 1.25rem;   /* 20px */
--space-6: 1.5rem;   /* 24px */
--space-8: 2rem;      /* 32px */
--space-10: 2.5rem;   /* 40px */
--space-12: 3rem;     /* 48px */
--space-16: 4rem;     /* 64px */
--space-20: 5rem;     /* 80px */
--space-24: 6rem;     /* 96px */
```

### 1.4 Border Radius

```css
--radius-sm: 0.375rem;  /* 6px */
--radius-md: 0.5rem;    /* 8px */
--radius-lg: 0.75rem;  /* 12px */
--radius-xl: 1rem;     /* 16px */
--radius-2xl: 1.5rem;  /* 24px */
--radius-full: 9999px;
```

### 1.5 Shadows

```css
--shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
--shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
--shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
--shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
--shadow-glass: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
```

---

## 2. Page Architecture

### 2.1 Homepage

```
┌─────────────────────────────────────────────────────────────┐
│ STICKY HEADER                                               │
│ [Logo] [Search Bar + Autocomplete] [Categories▼] [Icons]  │
├─────────────────────────────────────────────────────────────┤
│ HERO SECTION                                                │
│ ┌─────────────────────────┐  ┌───────────────────────────┐│
│ │ Quick Prescription      │  │ Trust Badges              ││
│ │ Upload Banner          │  │ • 24/7 Pharmacy           ││
│ │ [Upload Rx]            │  │ • Genuine Medicines       ││
│ │                         │  │ • Fast Delivery           ││
│ └─────────────────────────┘  └───────────────────────────┘│
├─────────────────────────────────────────────────────────────┤
│ MEGA MENU (on hover)                                       │
│ Categories: Medicines | OTC | Health | Baby Care | etc.   │
├─────────────────────────────────────────────────────────────┤
│ CATEGORY CARDS (8 grid)                                     │
│ [💊 Tablets] [💉 Injections] [🧴 Creams] [🌿 Herbal]...  │
├─────────────────────────────────────────────────────────────┤
│ FEATURED MEDICINES (Horizontal Scroll)                      │
│ [Product Cards with Quick Add]                              │
├─────────────────────────────────────────────────────────────┤
│ AI RECOMMENDATIONS                                          │
│ "Based on your health profile" + Product suggestions       │
├─────────────────────────────────────────────────────────────┤
│ OFFERS BANNER                                               │
│ [Seasonal Discounts - Full Width]                           │
├─────────────────────────────────────────────────────────────┤
│ TRUST SIGNALS                                               │
│ [Doctor Recommended] [Verified] [User Reviews]            │
├─────────────────────────────────────────────────────────────┤
│ HEALTH TIPS BLOG (3 columns)                                │
├─────────────────────────────────────────────────────────────┤
│ FOOTER                                                      │
└─────────────────────────────────────────────────────────────┘
```

### 2.2 Product Listing Page

```
┌─────────────────────────────────────────────────────────────┐
│ [Breadcrumb] Home > Pain Relief > Tablets                   │
├────────────┬────────────────────────────────────────────────┤
│ FILTERS    │ PRODUCT GRID (3-4 columns)                    │
│            │                                                │
│ Categories │ ┌──────┐ ┌──────┐ ┌──────┐ ┌──────┐          │
│ Brands     │ │ Prod │ │ Prod │ │ Prod │ │ Prod │          │
│ Price      │ │ Card │ │ Card │ │ Card │ │ Card │          │
│ Forms      │ └──────┘ └──────┘ └──────┘ └──────┘          │
│            │                                                │
│ [Apply]    │ [Load More] / [Pagination]                     │
└────────────┴────────────────────────────────────────────────┘
```

### 2.3 Product Details Page

```
┌─────────────────────────────────────────────────────────────┐
│ PRODUCT HEADER                                              │
│ Name | Generic Name | ★★★★★ (Reviews) | [Compare]         │
├─────────────────────────────────────────────────────────────┤
│ ┌────────────────────────┐  ┌────────────────────────────┐│
│ │ PRODUCT IMAGES         │  │ PRICE & PURCHASE            ││
│ │ [Main Image]           │  │ ৵ 150  [Add to Cart]        ││
│ │ [Thumbnails]           │  │ ৵ 120  (20% off)            ││
│ │                        │  │                             ││
│ │                        │  │ [Quantity Selector]         ││
│ │                        │  │ [Buy Now]                   ││
│ │                        │  │                             ││
│ │                        │  │ Delivery: Tomorrow          ││
│ └────────────────────────┘  └────────────────────────────┘│
├─────────────────────────────────────────────────────────────┤
│ PRODUCT DETAILS TABS                                        │
│ [Description] [Dosage] [Side Effects] [Reviews]           │
│                                                             │
│ Composition: Acetaminophen 500mg                           │
│ Manufacturer: Square Pharmaceuticals                        │
│ Type: Tablet                                                │
├─────────────────────────────────────────────────────────────┤
│ RELATED PRODUCTS                                             │
│ [Similar Products Carousel]                                 │
└─────────────────────────────────────────────────────────────┘
```

### 2.4 Cart & Checkout

```
┌─────────────────────────────────────────────────────────────┐
│ CART ITEMS                                                  │
│ ┌─────────────────────────────────────────────────────────┐│
│ │ [Image] Product Name                    ৵ 150   [−][2]││
│ │           Generic Name                        [Remove]││
│ └─────────────────────────────────────────────────────────┘│
│ Subtotal: ৵ 300                                             │
├─────────────────────────────────────────────────────────────┤
│ CHECKOUT FLOW                                               │
│ [1. Address] → [2. Payment] → [3. Confirm]                 │
│                                                             │
│ Payment Methods: bKash, Nagad, Card, COD                   │
└─────────────────────────────────────────────────────────────┘
```

### 2.5 User Dashboard

```
┌─────────────────────────────────────────────────────────────┐
│ SIDEBAR              │ MAIN CONTENT                         │
│                      │                                      │
│ • Dashboard         │ [Welcome Back, User!]               │
│ • My Orders         │                                      │
│ • Prescriptions     │ [Quick Stats]                        │
│ • Reorder           │ Orders: 12  |  Prescriptions: 3     │
│ • Profile           │                                      │
│ • Settings          │ [Recent Orders]                      │
│ • Logout            │ [Order Cards with Reorder Button]    │
└──────────────────────┴──────────────────────────────────────┘
```

---

## 3. Component Library

### 3.1 Core Components

| Component | Description | States |
|-----------|-------------|--------|
| `AppButton` | Primary CTA button | default, hover, active, disabled, loading |
| `AppInput` | Search/input field | default, focus, error, success |
| `AppCard` | Product/content card | default, hover, shadow |
| `AppBadge` | Status/category badge | default, success, warning, error |
| `AppModal` | Popup dialog | open, closed |
| `AppToast` | Notification popup | info, success, warning, error |
| `AppDropdown` | Menu dropdown | open, closed |
| `AppTabs` | Content tabs | active, inactive |
| `AppSkeleton` | Loading placeholder | loading |
| `AppRating` | Star rating display | readonly, interactive |
| `AppQuantity` | +/- quantity selector | default |
| `AppAccordion` | Collapsible sections | expanded, collapsed |

### 3.2 Medicine-Specific Components

| Component | Purpose |
|-----------|---------|
| `MedicineCard` | Product display with price, image, add-to-cart |
| `PrescriptionUploader` | Drag-drop file upload for Rx |
| `CategoryCard` | Category navigation with icon |
| `SearchAutocomplete` | Live search suggestions |
| `DosageCalculator` | Medicine dosage guidance |
| `InteractionWarning` | Drug interaction alerts |
| `OrderTracker` | Order status timeline |
| `EmergencyButton` | Quick order for urgent needs |

---

## 4. UX Guidelines

### 4.1 Accessibility
- Minimum touch target: 44x44px
- Color contrast: 4.5:1 minimum
- Focus indicators visible
- Screen reader friendly labels
- Large font mode option (up to 150%)

### 4.2 Performance
- Lazy load images below fold
- Skeleton screens during loading
- Optimized images (WebP)
- CDN ready structure
- Bundle size < 200KB initial

### 4.3 Responsive Breakpoints
```css
--breakpoint-sm: 640px;   /* Mobile landscape */
--breakpoint-md: 768px;   /* Tablet */
--breakpoint-lg: 1024px;  /* Desktop */
--breakpoint-xl: 1280px;  /* Large desktop */
--breakpoint-2xl: 1536px; /* Extra large */
```

---

## 5. SEO Structure

### 5.1 URL Patterns
```
/                       → Homepage
/categories             → All categories
/categories/{slug}     → Category page
/products               → Product listing
/products/{slug}       → Product details
/cart                  → Shopping cart
/checkout              → Checkout flow
/user/dashboard        → User dashboard
/prescriptions         → Prescription uploads
/orders/{id}           → Order tracking
/blog                  → Health tips
/contact               → Contact page
```

### 5.2 Schema Markup Ready
- Product schema (price, availability, reviews)
- Review schema
- FAQ schema
- Organization schema
- BreadcrumbList schema

---

## 6. Laravel Backend Architecture (SOLID)

### 6.1 Directory Structure
```
app/
├── Http/
│   ├── Controllers/Api/
│   │   ├── AuthController.php
│   │   ├── ProductController.php
│   │   ├── OrderController.php
│   │   ├── PrescriptionController.php
│   │   └── CategoryController.php
│   ├── Middleware/
│   └── Requests/ (Form Request Validation)
├── Services/
│   ├── Contracts/ (Interfaces)
│   │   ├── AuthServiceInterface.php
│   │   ├── ProductServiceInterface.php
│   │   └── OrderServiceInterface.php
│   └── Implementations/
│       ├── AuthService.php
│       ├── ProductService.php
│       └── OrderService.php
├── Repositories/
│   ├── Contracts/
│   │   ├── UserRepositoryInterface.php
│   │   └── ProductRepositoryInterface.php
│   └── Implementations/
│       ├── EloquentUserRepository.php
│       └── EloquentProductRepository.php
├── Models/
├── DTOs/
└── Enums/
```

### 6.2 SOLID Implementation

**Single Responsibility**: Each service handles one domain
**Open/Closed**: Use interfaces for extensibility
**Liskov Substitution**: Repository pattern allows swapping implementations
**Interface Segregation**: Small, focused interfaces
**Dependency Injection**: Services injected via constructors

---

## 7. Bangladesh Market Adaptations

### 7.1 Localization
- Language: English (primary) + Bangla (secondary)
- Currency: ৵ (Taka)
- Phone: +880 format
- Address: House, Road, Area, City, District

### 7.2 Payment Methods
- bKash (Mobile financial service - most popular)
- Nagad (Digital payment)
- Card (Visa/MasterCard)
- Cash on Delivery

### 7.3 Delivery
- Inside Dhaka: Same day / Next day
- Outside Dhaka: 2-5 days
- Express delivery option

---

## 8. Micro-interactions

### 8.1 Button Hover
```css
.btn-primary {
  transition: all 0.2s ease;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}
.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
}
```

### 8.2 Add to Cart Animation
- Button changes to checkmark
- Cart icon bounces
- Slide-in toast notification
- Smooth quantity update

### 8.3 Skeleton Loading
- Pulse animation on placeholder
- Gradient shimmer effect
- 300ms fade transition to content
