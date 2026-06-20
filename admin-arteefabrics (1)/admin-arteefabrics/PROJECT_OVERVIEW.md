# Paratma E-commerce Platform - Complete Project Overview

## 📋 Table of Contents
- [Project Description](#project-description)
- [Technology Stack](#technology-stack)
- [System Architecture](#system-architecture)
- [Database Schema](#database-schema)
- [API Documentation](#api-documentation)
- [Features Overview](#features-overview)
- [SEO Implementation](#seo-implementation)
- [Payment Integration](#payment-integration)
- [Admin Dashboard](#admin-dashboard)
- [Development Setup](#development-setup)
- [Deployment Guide](#deployment-guide)
- [Security Features](#security-features)
- [Performance Optimization](#performance-optimization)

---

## 🏢 Project Description

**Paratma E-commerce Platform** is a comprehensive Laravel-based e-commerce solution designed for modern online retail businesses. The platform provides a complete set of features including product catalog management, order processing, payment integration, SEO optimization, and comprehensive admin controls.

### Key Highlights
- **Modern Architecture**: Built with Laravel 10 and PHP 8.1+
- **RESTful API**: Complete API for frontend/mobile integration
- **SEO Optimized**: Advanced SEO tools and structured data
- **Payment Ready**: Square payment integration
- **Admin Dashboard**: Comprehensive management interface
- **Guest & User Support**: Both authenticated and guest shopping
- **Multi-platform Ready**: API-first approach for web/mobile

---

## 🛠️ Technology Stack

### **Backend Framework**
```
Laravel Framework: 10.10
PHP Version: 8.1+
Database: MySQL
Authentication: Laravel Sanctum
Authorization: Spatie Laravel Permission
```

### **Core Dependencies**
```json
{
  "php": "^8.1",
  "laravel/framework": "^10.10",
  "laravel/sanctum": "^3.3",
  "spatie/laravel-permission": "^6.20",
  "yajra/laravel-datatables": "^10.0"
}
```

### **Payment Integration**
```
Square API: v43.0.0.20250618
Payment Methods: Credit/Debit Cards, Digital Wallets
```

### **SEO & Marketing Tools**
```
- spatie/laravel-sitemap: XML sitemap generation
- spatie/schema-org: Structured data markup
- digitaldream/laravel-seo-tools: Meta tag management
- vormkracht10/laravel-seo-scanner: SEO auditing
```

### **File Storage & CDN**
```
- bunnycdn/storage: CDN integration
- intervention/image-laravel: Image processing
- unisharp/laravel-filemanager: File management
```

### **Frontend Build Tools**
```
- Vite: Modern build tool
- Axios: HTTP client
- Laravel Vite Plugin: Laravel integration
```

---

## 🏗️ System Architecture

### **Application Structure**
```
├── app/
│   ├── Console/Commands/        # Custom Artisan commands
│   ├── DataTables/             # DataTable classes
│   ├── Http/Controllers/
│   │   ├── API/                # API controllers
│   │   └── Admin/              # Admin panel controllers
│   ├── Models/                 # Eloquent models
│   ├── Services/               # Business logic services
│   └── Providers/              # Service providers
├── database/
│   ├── migrations/             # Database migrations
│   ├── seeders/                # Database seeders
│   └── factories/              # Model factories
├── routes/
│   ├── api.php                 # API routes
│   ├── web.php                 # Web routes
│   └── channels.php            # Broadcast channels
└── resources/
    └── views/                  # Blade templates
```

### **API Architecture**
- **RESTful Design**: Standard HTTP methods and status codes
- **Token Authentication**: Sanctum-based API tokens
- **Rate Limiting**: Throttling for API endpoints
- **Response Format**: Consistent JSON responses
- **Error Handling**: Standardized error responses

---

## 🗄️ Database Schema

### **Core E-commerce Tables**

#### **Products System**
```sql
products
├── id (PK)
├── title, slug, sku
├── price, old_price, sale_percentage
├── description (big_description, small_description)
├── stock, vendor, category_id
├── img_src, img_hover
├── sizes, colors (JSON)
├── is_featured, is_on_sale, hot_sale
├── is_new_arrival, is_best_seller
└── timestamps

product_images
├── id (PK)
├── product_id (FK)
├── image_path
└── timestamps

product_variants
├── id (PK)
├── product_id (FK)
├── size, color
├── price, stock
└── timestamps
```

#### **Order Management**
```sql
orders
├── id (PK)
├── user_id (FK), guest_id
├── address_id (FK)
├── total_amount, discount, final_amount
├── order_status, payment_status, payment_method
├── square_payment_id, square_order_id
├── receipt_url, square_payment_link
└── timestamps

order_details
├── id (PK)
├── order_id (FK)
├── product_id (FK)
├── quantity, price
└── timestamps
```

#### **User Management**
```sql
users
├── id (PK)
├── username, email, phone
├── email_verified_at
├── password, remember_token
├── is_blocked
└── timestamps

user_addresses
├── id (PK)
├── user_id (FK), guest_id
├── street, city, state, postal_code
├── is_default
└── timestamps
```

#### **Shopping Cart**
```sql
cart_items
├── id (PK)
├── user_id (FK), guest_id
├── product_id (FK)
├── quantity, price
├── discount, total
└── timestamps
```

### **Content Management Tables**

#### **Category System**
```sql
categories
├── id (PK)
├── name, slug
├── image, description
├── parent_id (FK - self referencing)
└── timestamps
```

#### **CMS Features**
```sql
pages
├── id (PK)
├── title, slug, content
├── type, category_id
├── meta_title, meta_description
└── timestamps

blog_posts
├── id (PK)
├── title, slug, content
├── blog_image, excerpt
├── published_at
└── timestamps

hero_sliders
├── id (PK)
├── heading, slug
├── description, image
├── button_text, button_link
├── order, is_active
└── timestamps
```

### **E-commerce Features**

#### **Reviews & Ratings**
```sql
product_reviews
├── id (PK)
├── product_id (FK)
├── user_id (FK)
├── customer_image
├── rating, comment
├── is_approved
└── timestamps
```

#### **Wishlist & Compare**
```sql
wishlists
├── id (PK)
├── user_id (FK)
├── product_id (FK)
└── timestamps

compare_products
├── id (PK)
├── user_id (FK)
├── product_id (FK)
└── timestamps
```

#### **Discount System**
```sql
coupons
├── id (PK)
├── code, type
├── value, minimum_amount
├── usage_limit, used_count
├── expires_at
└── timestamps

coupon_usage
├── id (PK)
├── coupon_id (FK)
├── user_id (FK)
├── order_id (FK)
└── timestamps
```

### **SEO & Analytics**

#### **SEO Management**
```sql
seo_settings
├── id (PK)
├── meta_title, meta_description, meta_keywords
├── robots_txt, htaccess
├── google_verification, bing_verification
├── company_info, company_name, company_logo
└── timestamps

seo_scans
├── id (PK)
├── pages, total_checks
├── failed_checks (JSON)
├── time, started_at, finished_at
└── timestamps

seo_scores
├── id (PK)
├── seo_scan_id (FK)
├── url, score
├── checks (JSON)
├── model_type, model_id
└── timestamps
```

### **System Configuration**

#### **Payment & Shipping**
```sql
transactions
├── id (PK)
├── order_id (FK)
├── payment_method, payment_id
├── amount, status
└── timestamps

shipping_zones
├── id (PK)
├── name, countries
└── timestamps

shipping_rates
├── id (PK)
├── zone_id (FK)
├── name, price
├── min_weight, max_weight
└── timestamps

taxes
├── id (PK)
├── state, rate
├── is_active
└── timestamps
```

#### **System Settings**
```sql
menus
├── id (PK)
├── title, url, menu_type
├── parent_id (FK)
├── submenus (JSON)
├── order
└── timestamps

s_m_t_p_s
├── id (PK)
├── smtp_host, smtp_port
├── smtp_username, smtp_password
├── smtp_encryption
├── from_email, from_name
└── timestamps

support_sessions
├── id (PK)
├── title, description
├── icon
└── timestamps
```

---

## 🔌 API Documentation

### **Base URL**
```
Development: http://localhost:8000/api
Production: https://yourdomain.com/api
```

### **Authentication**
```http
Authorization: Bearer {sanctum-token}
Content-Type: application/json
Accept: application/json
```

### **Product Management APIs**

#### **Get All Products**
```http
GET /api/products
Parameters:
  - page (optional): Page number for pagination
  - limit (optional): Items per page (default: 10)
```

**Response:**
```json
[
  {
    "id": 1,
    "title": "Product Name",
    "slug": "product-name",
    "price": 99.99,
    "old_price": 149.99,
    "sale_percentage": 33,
    "img_src": "https://cdn.example.com/product.jpg",
    "description": "Product description",
    "stock": 50,
    "sku": "PRD-001",
    "category": {
      "id": 1,
      "name": "Category Name"
    },
    "is_featured": true,
    "is_on_sale": true
  }
]
```

#### **Get Single Product**
```http
GET /api/products/{id}
```

#### **Filtered Product Search**
```http
GET /api/products/filtered
Parameters:
  - category_id (optional): Filter by category
  - min_price (optional): Minimum price
  - max_price (optional): Maximum price
  - is_featured (optional): Featured products only
  - search (optional): Search term
```

#### **Related Products**
```http
GET /api/products/{id}/related
```

#### **Products by Category**
```http
GET /api/products/category/{category_id}
```

### **Shopping Cart APIs**

#### **Get Cart Contents**
```http
GET /api/cart
```

**Response:**
```json
{
  "items": [
    {
      "id": 1,
      "product_id": 1,
      "product": {
        "title": "Product Name",
        "price": 99.99,
        "img_src": "image.jpg"
      },
      "quantity": 2,
      "total": 199.98
    }
  ],
  "subtotal": 199.98,
  "tax": 15.99,
  "total": 215.97
}
```

#### **Add to Cart**
```http
POST /api/cart/add
Body:
{
  "product_id": 1,
  "quantity": 2,
  "size": "M",
  "color": "Red"
}
```

#### **Update Cart Item**
```http
PUT /api/cart/update/{product_id}
Body:
{
  "quantity": 3
}
```

#### **Remove from Cart**
```http
DELETE /api/cart/remove/{product_id}
```

#### **Clear Cart**
```http
DELETE /api/cart/clear
```

### **Order Management APIs**

#### **Place Order**
```http
POST /api/placeOrder
Body:
{
  "address_id": 1,
  "payment_method": "square",
  "coupon_code": "SAVE10"
}
```

#### **Process Payment**
```http
POST /api/orderPayment
Body:
{
  "order_id": 1,
  "payment_token": "square_token"
}
```

#### **Get User Orders**
```http
GET /api/myOrders
Headers: Authorization: Bearer {token}
```

#### **Get Order Details**
```http
GET /api/orders/{order_id}
```

### **User Management APIs**

#### **User Registration**
```http
POST /api/register
Body:
{
  "username": "john_doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "phone": "+1234567890"
}
```

#### **User Login**
```http
POST /api/login
Body:
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "user": {
    "id": 1,
    "username": "john_doe",
    "email": "john@example.com"
  },
  "token": "sanctum_token_here"
}
```

#### **User Profile**
```http
GET /api/user-profile
Headers: Authorization: Bearer {token}
```

#### **Update Profile**
```http
POST /api/update-profile
Headers: Authorization: Bearer {token}
Body:
{
  "username": "john_doe_updated",
  "phone": "+1234567891"
}
```

### **Address Management APIs**

#### **Get User Addresses**
```http
GET /api/address
Headers: Authorization: Bearer {token}
```

#### **Add Address**
```http
POST /api/address
Headers: Authorization: Bearer {token}
Body:
{
  "street": "123 Main St",
  "city": "New York",
  "state": "NY",
  "postal_code": "10001",
  "is_default": true
}
```

#### **Update Address**
```http
PUT /api/address/{address_id}
Headers: Authorization: Bearer {token}
Body: {address_data}
```

#### **Delete Address**
```http
DELETE /api/address/{address_id}
Headers: Authorization: Bearer {token}
```

### **Wishlist & Compare APIs**

#### **Wishlist Management**
```http
GET /api/wishlist              # Get wishlist
POST /api/wishlist             # Add to wishlist
DELETE /api/wishlist/{product} # Remove from wishlist
Headers: Authorization: Bearer {token}
```

#### **Product Comparison**
```http
GET /api/compare              # Get compare list
POST /api/compare             # Add to compare
DELETE /api/compare/{product} # Remove from compare
Headers: Authorization: Bearer {token}
```

### **Coupon Management APIs**

#### **Apply Coupon**
```http
POST /api/coupons/apply
Body:
{
  "code": "SAVE10",
  "cart_total": 100.00
}
```

#### **Validate Coupon**
```http
POST /api/coupons/validate
Body:
{
  "code": "SAVE10"
}
```

#### **Available Coupons**
```http
GET /api/coupons/available
```

### **Payment Integration APIs**

#### **Square Payment**
```http
POST /api/pay/square
Body:
{
  "source_id": "square_payment_source",
  "amount": 10000,
  "currency": "USD",
  "order_id": 1
}
```

#### **Square Webhook**
```http
POST /api/square/webhook
Body: {square_webhook_payload}
```

### **Content Management APIs**

#### **Categories**
```http
GET /api/categories
```

**Response:**
```json
[
  {
    "id": 1,
    "name": "Electronics",
    "slug": "electronics",
    "image": "category.jpg",
    "description": "Electronic products"
  }
]
```

#### **Pages**
```http
GET /api/pages/grouped-by-category  # Grouped pages
GET /api/pages/{slug}               # Single page by slug
```

#### **Blog Posts**
```http
GET /api/blogs
```

#### **Hero Sliders**
```http
GET /api/hero-slides
```

#### **Menus**
```http
GET /api/menu           # Site navigation
GET /api/footer         # Footer content
```

### **SEO & Analytics APIs**

#### **SEO Data**
```http
GET /api/seo/{slug}     # Get page SEO data
```

#### **Sitemap APIs**
```http
GET /api/sitemap              # Sitemap data for frontend
GET /api/sitemap/stats        # Sitemap statistics
GET /api/sitemap/config       # Sitemap configuration
POST /api/sitemap/generate    # Generate sitemap
```

### **System APIs**

#### **Shipping Options**
```http
GET /api/shippings
```

#### **Tax Rates**
```http
GET /api/taxes         # All tax rates
GET /api/taxes/{state} # State-specific tax
```

#### **Product Reviews**
```http
GET /api/reviews       # Customer reviews
```

#### **Support**
```http
GET /api/support/session      # Support session info
GET /api/order-tracking       # Order tracking page
GET /api/banner-collection    # Banner collections
```

---

## 🚀 Features Overview

### **E-commerce Core Features**
- ✅ **Product Catalog**: Complete product management with variants, images, categories
- ✅ **Shopping Cart**: Session-based cart with guest support
- ✅ **Order Processing**: Complete order lifecycle management
- ✅ **Payment Integration**: Square payment gateway integration
- ✅ **User Accounts**: Registration, login, profile management
- ✅ **Guest Checkout**: Allow purchases without registration
- ✅ **Address Management**: Multiple shipping addresses per user
- ✅ **Wishlist**: Save products for later
- ✅ **Product Comparison**: Compare multiple products
- ✅ **Coupon System**: Discount codes and promotions
- ✅ **Product Reviews**: Customer reviews and ratings
- ✅ **Tax Calculation**: State-based tax rates

### **Content Management**
- ✅ **CMS Pages**: Dynamic page management
- ✅ **Blog System**: Content marketing capabilities
- ✅ **Menu Management**: Dynamic navigation menus
- ✅ **Hero Sliders**: Homepage banner management
- ✅ **Footer Management**: Dynamic footer content
- ✅ **Banner Collections**: Promotional banner system

### **SEO & Marketing**
- ✅ **SEO Optimization**: Meta tags, Open Graph, Twitter Cards
- ✅ **Structured Data**: Schema.org markup for search engines
- ✅ **XML Sitemaps**: Automatically generated sitemaps
- ✅ **SEO Scanning**: Automated SEO audits
- ✅ **Redirect Management**: 404 redirect handling
- ✅ **Clean URLs**: SEO-friendly slug-based URLs
- ✅ **Social Media Integration**: Open Graph and Twitter Cards

### **Admin Dashboard**
- ✅ **Product Management**: CRUD operations with DataTables
- ✅ **Order Management**: Order tracking and status updates
- ✅ **User Management**: Customer account administration
- ✅ **Content Management**: Pages, blogs, menus administration
- ✅ **SEO Tools**: SEO settings and monitoring
- ✅ **Analytics**: Sales and performance metrics
- ✅ **File Management**: Image and asset management
- ✅ **Backup System**: Automated database backups

### **Technical Features**
- ✅ **API-First Architecture**: RESTful API for all operations
- ✅ **Authentication**: Sanctum token-based authentication
- ✅ **Authorization**: Role-based access control
- ✅ **Image Processing**: Automatic image optimization
- ✅ **CDN Integration**: BunnyCDN for fast asset delivery
- ✅ **Email System**: SMTP configuration and management
- ✅ **Caching**: Laravel cache for performance
- ✅ **Rate Limiting**: API throttling and security

---

## 🔍 SEO Implementation

### **Comprehensive SEO Strategy**

#### **Technical SEO**
```php
// Automatic slug generation
protected static function boot()
{
    parent::boot();
    
    static::creating(function ($model) {
        if (empty($model->slug)) {
            $model->slug = Str::slug($model->title);
        }
    });
}
```

#### **Meta Tag Management**
- **Page Titles**: Dynamic title generation
- **Meta Descriptions**: Optimized descriptions
- **Meta Keywords**: Relevant keyword targeting
- **Canonical URLs**: Duplicate content prevention
- **Open Graph Tags**: Social media optimization
- **Twitter Cards**: Twitter sharing optimization

#### **Structured Data (Schema.org)**
```php
// Product Schema
public function generateProductSchema(Product $product)
{
    return Schema::product()
        ->name($product->title)
        ->description($product->small_description)
        ->sku($product->sku)
        ->brand(Schema::brand()->name($product->vendor))
        ->offers(
            Schema::offer()
                ->price($product->price)
                ->priceCurrency('USD')
                ->availability($product->stock > 0 ? 
                    'https://schema.org/InStock' : 
                    'https://schema.org/OutOfStock')
        );
}
```

#### **XML Sitemap Features**
- **Automatic Generation**: Daily sitemap updates
- **Priority Settings**: Page importance ranking
- **Change Frequency**: Update frequency hints
- **Image Sitemaps**: Product image indexing
- **Multi-language Support**: Ready for internationalization

#### **SEO Monitoring**
```bash
# SEO Scan Command
php artisan seo:scan

# Sitemap Generation
php artisan sitemap:generate
```

### **URL Structure**
```
Products: /products/{slug}
Categories: /categories/{slug}
Pages: /pages/{slug}
Blog: /blog/{slug}
```

---

## 💳 Payment Integration

### **Square Payment Gateway**

#### **Features Supported**
- ✅ **Credit/Debit Cards**: All major card types
- ✅ **Digital Wallets**: Apple Pay, Google Pay
- ✅ **Secure Payments**: PCI DSS compliant
- ✅ **Webhooks**: Real-time payment notifications
- ✅ **Refunds**: Automated refund processing
- ✅ **Receipts**: Automatic receipt generation

#### **Payment Flow**
```mermaid
sequenceDiagram
    Customer->>Frontend: Add items to cart
    Frontend->>API: POST /api/cart/add
    Customer->>Frontend: Proceed to checkout
    Frontend->>API: POST /api/placeOrder
    API->>Square: Create payment request
    Square->>API: Payment confirmation
    API->>Database: Update order status
    API->>Customer: Send confirmation email
```

#### **Implementation**
```php
// Square Payment Controller
public function pay(Request $request)
{
    $payment = $this->squareClient->getPaymentsApi()->createPayment([
        'source_id' => $request->source_id,
        'amount_money' => [
            'amount' => $request->amount * 100, // Convert to cents
            'currency' => 'USD'
        ],
        'idempotency_key' => uniqid()
    ]);
    
    return response()->json($payment->getResult());
}
```

### **Webhook Handling**
```php
// Webhook verification and processing
public function webhook(Request $request)
{
    $signature = $request->header('X-Square-Signature');
    $body = $request->getContent();
    
    // Verify webhook signature
    if (!$this->verifyWebhook($signature, $body)) {
        return response()->json(['error' => 'Invalid signature'], 400);
    }
    
    // Process webhook event
    $event = json_decode($body, true);
    $this->processWebhookEvent($event);
    
    return response()->json(['status' => 'success']);
}
```

---

## 🔐 Security Features

### **Authentication & Authorization**
```php
// Sanctum Token Authentication
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});

// Role-based Authorization
$user->assignRole('admin');
$user->givePermissionTo('manage-products');
```

### **Data Protection**
- ✅ **CSRF Protection**: Laravel's built-in CSRF tokens
- ✅ **SQL Injection**: Eloquent ORM with parameter binding
- ✅ **XSS Prevention**: Blade template escaping
- ✅ **Input Validation**: Form request validation
- ✅ **Rate Limiting**: API throttling
- ✅ **Password Hashing**: Bcrypt encryption
- ✅ **Secure Headers**: HTTPS enforcement

### **API Security**
```php
// Rate limiting
Route::middleware(['throttle:api'])->group(function () {
    // API routes
});

// Input validation
public function store(ProductRequest $request)
{
    $validated = $request->validated();
    // Process validated data
}
```

---

## ⚡ Performance Optimization

### **Database Optimization**
```php
// Eager loading relationships
$products = Product::with(['category', 'productImages', 'productVariants'])
    ->paginate(10);

// Database indexing
Schema::table('products', function (Blueprint $table) {
    $table->index(['category_id', 'is_featured']);
    $table->index('slug');
});
```

### **Caching Strategy**
```php
// Cache frequently accessed data
$categories = Cache::remember('categories', 3600, function () {
    return Category::all();
});

// Cache API responses
Route::middleware(['cache.headers:public;max_age=3600'])->group(function () {
    Route::get('/api/products', [ProductController::class, 'index']);
});
```

### **Image Optimization**
```php
// Automatic image resizing
$image = Image::make($file)
    ->resize(800, 600, function ($constraint) {
        $constraint->aspectRatio();
        $constraint->upsize();
    })
    ->encode('jpg', 80);
```

### **CDN Integration**
```php
// BunnyCDN configuration
'bunnycdn' => [
    'hostname' => env('BUNNYCDN_HOSTNAME'),
    'storage_zone' => env('BUNNYCDN_STORAGE_ZONE'),
    'api_key' => env('BUNNYCDN_API_KEY'),
]
```

---

## 🚀 Development Setup

### **Requirements**
- PHP 8.1 or higher
- Composer
- Node.js & NPM
- MySQL 5.7+
- Laravel CLI

### **Installation Steps**

#### **1. Clone Repository**
```bash
git clone https://github.com/ilearn-code/api.paratma.git
cd api.paratma
```

#### **2. Install Dependencies**
```bash
# PHP dependencies
composer install

# Node dependencies
npm install
```

#### **3. Environment Configuration**
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

#### **4. Database Setup**
```bash
# Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=paratma_ecommerce
DB_USERNAME=root
DB_PASSWORD=

# Run migrations
php artisan migrate

# Seed database (optional)
php artisan db:seed
```

#### **5. Storage & Assets**
```bash
# Create storage link
php artisan storage:link

# Build assets
npm run build
```

#### **6. Additional Configuration**

**Payment Configuration:**
```env
SQUARE_APPLICATION_ID=your_square_app_id
SQUARE_ACCESS_TOKEN=your_square_access_token
SQUARE_ENVIRONMENT=sandbox
SQUARE_WEBHOOK_SIGNATURE_KEY=your_webhook_key
```

**CDN Configuration:**
```env
BUNNYCDN_HOSTNAME=your-cdn-hostname.b-cdn.net
BUNNYCDN_STORAGE_ZONE=your-storage-zone
BUNNYCDN_API_KEY=your-api-key
```

**Email Configuration:**
```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
```

### **Development Commands**

#### **Laravel Artisan Commands**
```bash
# Start development server
php artisan serve

# Generate sitemap
php artisan sitemap:generate

# Run SEO scan
php artisan seo:scan

# Create backup
php artisan backup:run

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

#### **Asset Building**
```bash
# Development build
npm run dev

# Production build
npm run build

# Watch for changes
npm run dev -- --watch
```

### **Testing**
```bash
# Run PHP tests
php artisan test

# Run specific test
php artisan test --filter ProductTest
```

---

## 🌐 Deployment Guide

### **Production Requirements**
- Web server (Nginx/Apache)
- PHP 8.1+ with required extensions
- MySQL 5.7+ or 8.0+
- SSL certificate
- Process manager (Supervisor)

### **Deployment Steps**

#### **1. Server Setup**
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install PHP and extensions
sudo apt install php8.1-fpm php8.1-mysql php8.1-xml php8.1-curl php8.1-gd php8.1-mbstring php8.1-zip

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs
```

#### **2. Application Deployment**
```bash
# Clone repository
git clone https://github.com/ilearn-code/api.paratma.git /var/www/paratma
cd /var/www/paratma

# Install dependencies
composer install --optimize-autoloader --no-dev
npm ci && npm run build

# Set permissions
sudo chown -R www-data:www-data /var/www/paratma
sudo chmod -R 755 /var/www/paratma
sudo chmod -R 775 /var/www/paratma/storage
sudo chmod -R 775 /var/www/paratma/bootstrap/cache
```

#### **3. Environment Configuration**
```bash
# Copy and configure environment
cp .env.example .env
php artisan key:generate

# Configure production settings
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database configuration
DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=paratma_production
DB_USERNAME=paratma_user
DB_PASSWORD=secure_password

# Cache configuration
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

#### **4. Database Setup**
```bash
# Run migrations
php artisan migrate --force

# Optimize application
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### **5. Web Server Configuration**

**Nginx Configuration:**
```nginx
server {
    listen 80;
    listen [::]:80;
    server_name yourdomain.com www.yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/paratma/public;

    # SSL Configuration
    ssl_certificate /path/to/certificate.crt;
    ssl_certificate_key /path/to/private.key;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

#### **6. Process Management**

**Supervisor Configuration:**
```ini
[program:paratma-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/paratma/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/paratma/storage/logs/worker.log
```

#### **7. Scheduled Tasks**
```bash
# Add to crontab
* * * * * cd /var/www/paratma && php artisan schedule:run >> /dev/null 2>&1
```

### **Monitoring & Maintenance**

#### **Log Management**
```bash
# View application logs
tail -f /var/www/paratma/storage/logs/laravel.log

# View web server logs
tail -f /var/log/nginx/access.log
tail -f /var/log/nginx/error.log
```

#### **Performance Monitoring**
```bash
# Monitor server resources
htop
iotop
nethogs

# Database monitoring
mysql -u root -p -e "SHOW PROCESSLIST;"
```

#### **Backup Strategy**
```bash
# Database backup
php artisan backup:run

# Schedule automated backups
0 2 * * * cd /var/www/paratma && php artisan backup:run
0 3 * * * cd /var/www/paratma && php artisan backup:clean
```

---

## 📊 API Response Examples

### **Success Responses**

#### **Product List Response**
```json
{
  "data": [
    {
      "id": 1,
      "title": "Premium Cotton T-Shirt",
      "slug": "premium-cotton-t-shirt",
      "price": 29.99,
      "old_price": 39.99,
      "sale_percentage": 25,
      "img_src": "https://cdn.example.com/products/shirt-1.jpg",
      "stock": 150,
      "sku": "SHIRT-001",
      "category": {
        "id": 1,
        "name": "Clothing",
        "slug": "clothing"
      },
      "is_featured": true,
      "is_on_sale": true,
      "rating": 4.5,
      "review_count": 23
    }
  ],
  "pagination": {
    "current_page": 1,
    "last_page": 5,
    "per_page": 10,
    "total": 50
  }
}
```

#### **Order Details Response**
```json
{
  "order": {
    "id": 1001,
    "order_number": "ORD-1001",
    "status": "Processing",
    "payment_status": "Paid",
    "created_at": "2025-07-23T10:30:00Z",
    "total_amount": 149.97,
    "discount": 15.00,
    "final_amount": 134.97,
    "shipping_address": {
      "street": "123 Main Street",
      "city": "New York",
      "state": "NY",
      "postal_code": "10001"
    },
    "items": [
      {
        "product_name": "Premium Cotton T-Shirt",
        "quantity": 3,
        "unit_price": 29.99,
        "total": 89.97
      }
    ]
  }
}
```

### **Error Responses**

#### **Validation Error**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": [
      "The email field is required."
    ],
    "password": [
      "The password must be at least 8 characters."
    ]
  }
}
```

#### **Authentication Error**
```json
{
  "message": "Unauthenticated.",
  "error": "Token not provided or invalid"
}
```

#### **Resource Not Found**
```json
{
  "message": "Product not found",
  "error": "The requested product does not exist"
}
```

---

## 🔄 Changelog & Version History

### **Version 1.0.0** (Current)
- ✅ Initial release with core e-commerce features
- ✅ Square payment integration
- ✅ Comprehensive SEO implementation
- ✅ Admin dashboard with DataTables
- ✅ RESTful API architecture
- ✅ Guest and authenticated user support

### **Planned Features** (Future Versions)
- 🔄 Multi-vendor marketplace support
- 🔄 Advanced analytics dashboard
- 🔄 Mobile app (React Native)
- 🔄 Multi-language support
- 🔄 Advanced reporting system
- 🔄 Inventory management
- 🔄 Email marketing integration
- 🔄 Social media login
- 🔄 Product bundles and upsells
- 🔄 Subscription products

---

## 📞 Support & Documentation

### **Documentation Links**
- [Laravel Documentation](https://laravel.com/docs)
- [Square API Documentation](https://developer.squareup.com/docs)
- [Sanctum Documentation](https://laravel.com/docs/sanctum)
- [DataTables Documentation](https://datatables.net/)

### **Community & Support**
- **GitHub Repository**: https://github.com/ilearn-code/api.paratma
- **Issue Tracking**: GitHub Issues
- **Documentation**: This README file
- **Email Support**: support@paratma.com

### **Contributing**
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

### **License**
This project is licensed under the MIT License. See the LICENSE file for details.

---

**Last Updated**: July 23, 2025  
**Version**: 1.0.0  
**Maintainer**: Paratma Development Team
