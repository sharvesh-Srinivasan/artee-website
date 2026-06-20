<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\Category;
use App\Models\HeroSlider;
use Illuminate\Support\Str;

class GenerateSlugs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:slugs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate slugs for existing products, categories, and hero sliders';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generating slugs for existing records...');

        // Generate slugs for products
        $products = Product::whereNull('slug')->get();
        foreach ($products as $product) {
            $baseSlug = Str::slug($product->title);
            $slug = $baseSlug;
            $counter = 1;
            
            while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            
            $product->update(['slug' => $slug]);
            $this->line("Generated slug for product: {$product->title} -> {$slug}");
        }

        // Generate slugs for categories
        $categories = Category::whereNull('slug')->get();
        foreach ($categories as $category) {
            $baseSlug = Str::slug($category->name);
            $slug = $baseSlug;
            $counter = 1;
            
            while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            
            $category->update(['slug' => $slug]);
            $this->line("Generated slug for category: {$category->name} -> {$slug}");
        }

        // Generate slugs for hero sliders
        $sliders = HeroSlider::whereNull('slug')->get();
        foreach ($sliders as $slider) {
            $baseSlug = Str::slug($slider->heading);
            $slug = $baseSlug;
            $counter = 1;
            
            while (HeroSlider::where('slug', $slug)->where('id', '!=', $slider->id)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            
            $slider->update(['slug' => $slug]);
            $this->line("Generated slug for hero slider: {$slider->heading} -> {$slug}");
        }

        $this->info('Slug generation completed!');
    }
}
