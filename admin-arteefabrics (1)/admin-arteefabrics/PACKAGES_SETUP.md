# Laravel Packages Setup Documentation

This document provides comprehensive setup and usage instructions for all the installed Laravel packages.

## 📦 Installed Packages

### 1. Spatie Laravel Sitemap
**Package**: `spatie/laravel-sitemap`
**Purpose**: Generate XML sitemaps for better SEO

### 2. Spatie Laravel Missing Page Redirector
**Package**: `spatie/laravel-missing-page-redirector`
**Purpose**: Handle 404 redirects automatically

### 3. Spatie Schema.org
**Package**: `spatie/schema-org`
**Purpose**: Generate structured data for better search engine understanding

### 4. DigitalDream Laravel SEO Tools
**Package**: `digitaldream/laravel-seo-tools`
**Purpose**: Comprehensive SEO management tools

### 5. Spatie Laravel Backup
**Package**: `spatie/laravel-backup`
**Purpose**: Automated database and file backups

### 6. Vormkracht10 Laravel SEO Scanner
**Package**: `vormkracht10/laravel-seo-scanner`
**Purpose**: Scan website for SEO issues and improvements

---

## 🗺️ Sitemap Setup

### Configuration
The sitemap configuration is located at `config/sitemap.php`

### Usage

#### Generate Sitemap Command
```bash
php artisan sitemap:generate
```

#### Custom Sitemap Command
A custom command has been created at `app/Console/Commands/GenerateSitemap.php` that includes:
- Static pages (home, products, about, contact)
- Dynamic categories
- Dynamic products
- Proper priority and change frequency settings

#### Schedule Sitemap Generation
Add to `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('sitemap:generate')->daily();
}
```

#### Access Sitemap
The sitemap will be available at: `https://yoursite.com/sitemap.xml`

---

## 🔄 Redirect Management

### Configuration
Configuration file: `config/missing-page-redirector.php`

### Current Redirects
The following redirects are configured:
- `/shop` → `/products`
- `/store` → `/products`
- `/catalog` → `/products`
- `/home` → `/`
- `/about-us` → `/about`
- `/contact-us` → `/contact`
- And more...

### Add New Redirects
Edit `config/missing-page-redirector.php`:
```php
'redirects' => [
    '/old-page' => '/new-page',
    '/old-blog/{url}' => '/new-blog/{url}',
],
```

### Middleware
A custom middleware `RedirectMiddleware` has been created to handle redirects.

### Register Middleware
Add to `app/Http/Kernel.php`:
```php
protected $middleware = [
    // ... other middleware
    \App\Http\Middleware\RedirectMiddleware::class,
];
```

---

## 🏷️ Schema.org Structured Data

### Schema Service
A comprehensive schema service has been created at `app/Services/SchemaService.php`

### Available Schema Types
1. **Organization Schema**
2. **Product Schema**
3. **Category Schema**
4. **Breadcrumb Schema**
5. **WebSite Schema**
6. **LocalBusiness Schema**

### Usage in Controllers
```php
use App\Services\SchemaService;

class ProductController extends Controller
{
    public function show(Product $product)
    {
        $schemaService = new SchemaService();
        $productSchema = $schemaService->generateProductSchema($product);
        
        return view('product.show', compact('product', 'productSchema'));
    }
}
```

### Usage in Blade Templates
```blade
@if(isset($productSchema))
    <script type="application/ld+json">
        {!! $productSchema->toScript() !!}
    </script>
@endif
```

### Example Schema Output
```json
{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "Product Name",
    "description": "Product description",
    "sku": "SKU123",
    "brand": {
        "@type": "Brand",
        "name": "Brand Name"
    },
    "offers": {
        "@type": "Offer",
        "price": "99.99",
        "priceCurrency": "USD",
        "availability": "https://schema.org/InStock"
    }
}
```

---

## 🔍 SEO Tools

### DigitalDream Laravel SEO Tools
This package provides comprehensive SEO management capabilities.

#### Features
- Meta tag management
- Open Graph tags
- Twitter Card tags
- Canonical URLs
- Robots.txt generation
- XML sitemap generation

#### Usage
```php
use DigitalDream\LaravelSeoTools\LaravelSeoTools;

// Set meta tags
LaravelSeoTools::setTitle('Page Title');
LaravelSeoTools::setDescription('Page description');
LaravelSeoTools::setKeywords('keyword1, keyword2');
LaravelSeoTools::setCanonical('https://yoursite.com/page');

// Generate meta tags
echo LaravelSeoTools::generate();
```

---

## 💾 Backup System

### Configuration
Configuration file: `config/backup.php`

### Features
- Database backups
- File backups
- Compression support
- Encryption support
- Multiple storage destinations
- Email notifications

### Commands
```bash
# Create a backup
php artisan backup:run

# List all backups
php artisan backup:list

# Clean old backups
php artisan backup:clean

# Monitor backup health
php artisan backup:monitor
```

### Schedule Backups
Add to `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('backup:run')->daily()->at('02:00');
    $schedule->command('backup:clean')->daily()->at('03:00');
    $schedule->command('backup:monitor')->daily()->at('04:00');
}
```

### Environment Variables
Add to `.env`:
```env
BACKUP_ARCHIVE_PASSWORD=your-backup-password
BACKUP_NOTIFICATIONS_MAIL=admin@yoursite.com
```

---

## 🔍 SEO Scanner

### Vormkracht10 Laravel SEO Scanner
Automated SEO auditing and improvement suggestions.

### Usage
```bash
# Scan your website
php artisan seo:scan

# Scan specific URL
php artisan seo:scan https://yoursite.com/page
```

### Features
- Meta tag analysis
- Image alt text checking
- Heading structure analysis
- Internal linking analysis
- Page speed suggestions
- Mobile-friendliness checks

### Custom Scanner Command
A custom command has been created at `app/Console/Commands/SeoScanner.php` with enhanced reporting.

---

## 🚀 Implementation Guide

### Step 1: Register Middleware
Add to `app/Http/Kernel.php`:
```php
protected $middleware = [
    // ... existing middleware
    \App\Http\Middleware\RedirectMiddleware::class,
];
```

### Step 2: Schedule Commands
Add to `app/Console/Kernel.php`:
```php
protected function schedule(Schedule $schedule)
{
    // Daily sitemap generation
    $schedule->command('sitemap:generate')->daily()->at('01:00');
    
    // Daily backups
    $schedule->command('backup:run')->daily()->at('02:00');
    $schedule->command('backup:clean')->daily()->at('03:00');
    
    // Weekly SEO scan
    $schedule->command('seo:scan')->weekly()->sundays()->at('04:00');
}
```

### Step 3: Add Schema to Layout
Add to your main layout file:
```blade
<!DOCTYPE html>
<html>
<head>
    <!-- Existing head content -->
    
    @if(isset($pageSchema))
        <script type="application/ld+json">
            {!! $pageSchema->toScript() !!}
        </script>
    @endif
    
    <!-- SEO Tools meta tags -->
    {!! LaravelSeoTools::generate() !!}
</head>
<body>
    <!-- Your content -->
</body>
</html>
```

### Step 4: Update Controllers
Example product controller:
```php
use App\Services\SchemaService;

class ProductController extends Controller
{
    public function show(Product $product)
    {
        $schemaService = new SchemaService();
        $productSchema = $schemaService->generateProductSchema($product);
        
        return view('product.show', compact('product', 'productSchema'));
    }
}
```

---

## 📊 Monitoring and Maintenance

### Daily Tasks
- Sitemap generation
- Database backups
- Backup cleanup

### Weekly Tasks
- SEO scanning
- Performance monitoring
- Error log review

### Monthly Tasks
- Redirect analysis
- Schema validation
- Backup restoration testing

### Commands Summary
```bash
# SEO and Sitemap
php artisan sitemap:generate
php artisan seo:scan

# Backup Management
php artisan backup:run
php artisan backup:list
php artisan backup:clean
php artisan backup:monitor

# Custom Commands
php artisan sitemap:generate
php artisan seo:scan https://yoursite.com
```

---

## 🔧 Troubleshooting

### Common Issues

#### Sitemap Generation Fails
- Check file permissions on `public/` directory
- Verify database connections
- Check for memory limits

#### Redirects Not Working
- Ensure middleware is registered
- Check configuration file syntax
- Verify route definitions

#### Schema Not Displaying
- Check JSON syntax
- Verify schema service instantiation
- Check for JavaScript errors

#### Backup Failures
- Verify storage disk permissions
- Check available disk space
- Review backup configuration

### Debug Commands
```bash
# Test sitemap generation
php artisan sitemap:generate --verbose

# Test redirects
php artisan route:list

# Test backup
php artisan backup:run --only-db

# Test SEO scanner
php artisan seo:scan --debug
```

---

## 📈 Performance Optimization

### Sitemap Optimization
- Use database indexing for faster queries
- Implement caching for sitemap generation
- Consider pagination for large sites

### Schema Optimization
- Cache schema generation
- Use lazy loading for related data
- Minimize schema payload size

### Backup Optimization
- Use compression for faster transfers
- Implement incremental backups
- Use cloud storage for redundancy

---

## 🔒 Security Considerations

### Backup Security
- Encrypt backup files
- Use secure storage locations
- Implement access controls

### SEO Security
- Validate user inputs
- Sanitize meta content
- Prevent XSS in schema data

### Redirect Security
- Validate redirect URLs
- Prevent redirect loops
- Monitor for malicious redirects

---

This setup provides a comprehensive SEO and maintenance solution for your Laravel e-commerce application. All packages are configured and ready to use! 