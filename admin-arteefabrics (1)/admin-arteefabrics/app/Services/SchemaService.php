<?php

namespace App\Services;

use Spatie\SchemaOrg\Schema;
use App\Models\Product;
use App\Models\Category;
use App\Models\HeroSlider;

class SchemaService
{
    /**
     * Generate Organization schema
     */
    public function generateOrganizationSchema()
    {
        return Schema::organization()
            ->name('artee fabrics & home')
            ->url(config('app.url'))
            ->logo(config('app.url') . '/images/logo.png')
            ->description('Your trusted source for quality products')
            ->address(
                Schema::postalAddress()
                    ->streetAddress('123 Main Street')
                    ->addressLocality('City')
                    ->addressRegion('State')
                    ->postalCode('12345')
                    ->addressCountry('US')
            )
            ->contactPoint(
                Schema::contactPoint()
                    ->telephone('+1-555-123-4567')
                    ->contactType('customer service')
            );
    }

    /**
     * Generate Product schema
     */
    public function generateProductSchema(Product $product)
    {
        $schema = Schema::product()
            ->name($product->title)
            ->description($product->small_description)
            ->sku($product->sku)
            ->brand(
                Schema::brand()
                    ->name($product->vendor ?: 'artee fabrics & home')
            )
            ->offers(
                Schema::offer()
                    ->price($product->price)
                    ->priceCurrency('USD')
                    ->availability($product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock')
                    ->url(config('app.url') . '/product/' . $product->id)
            );

        if ($product->img_src) {
            $schema->image($product->img_src);
        }

        if ($product->old_price && $product->old_price > $product->price) {
            $schema->offers(
                Schema::offer()
                    ->price($product->price)
                    ->priceCurrency('USD')
                    ->highPrice($product->old_price)
                    ->lowPrice($product->price)
                    ->availability($product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock')
                    ->url(config('app.url') . '/product/' . $product->id)
            );
        }

        return $schema;
    }

    /**
     * Generate Category schema
     */
    public function generateCategorySchema(Category $category)
    {
        return Schema::collectionPage()
            ->name($category->name)
            ->description('Browse ' . $category->name . ' products')
            ->url(config('app.url') . '/category/' . $category->id);
    }

    /**
     * Generate Breadcrumb schema
     */
    public function generateBreadcrumbSchema($items)
    {
        $breadcrumbList = Schema::breadcrumbList();
        $listItems = [];

        foreach ($items as $index => $item) {
            $listItems[] = Schema::listItem()
                ->position($index + 1)
                ->name($item['name'])
                ->item(config('app.url') . $item['url']);
        }

        return $breadcrumbList->itemListElement($listItems);
    }

    /**
     * Generate WebSite schema
     */
    public function generateWebSiteSchema()
    {
        return Schema::webSite()
            ->name('artee fabrics & home')
            ->url(config('app.url'))
            ->potentialAction(
                Schema::searchAction()
                    ->target(config('app.url') . '/search?q={search_term_string}')
                    ->queryInput('required name=search_term_string')
            );
    }

    /**
     * Generate LocalBusiness schema
     */
    public function generateLocalBusinessSchema()
    {
        return Schema::localBusiness()
            ->name('artee fabrics & home store')
            ->description('artee fabrics & home store')
            ->url(config('app.url'))
            ->telephone('+1-555-123-4567')
            ->address(
                Schema::postalAddress()
                    ->streetAddress('123 Main Street')
                    ->addressLocality('City')
                    ->addressRegion('State')
                    ->postalCode('12345')
                    ->addressCountry('US')
            )
            ->geo(
                Schema::geoCoordinates()
                    ->latitude(40.7128)
                    ->longitude(-74.0060)
            )
            ->openingHoursSpecification([
                Schema::openingHoursSpecification()
                    ->dayOfWeek(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'])
                    ->opens('09:00')
                    ->closes('18:00'),
                Schema::openingHoursSpecification()
                    ->dayOfWeek(['Saturday'])
                    ->opens('10:00')
                    ->closes('16:00')
            ]);
    }
} 