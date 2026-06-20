<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ImportMagentoSqlFiles extends Command
{
    protected $signature = 'import:magento-files 
        {--limit=10 : Number of rows to import}
        {--full : Import all data}';

    protected $description = 'Import Magento SQL files to Laravel tables';

    private $productCount = 0;
    private $categoryCount = 0;
    private $errorCount = 0;
    private $categoryMap = [];

    public function handle()
    {
        try {
            $this->info('🚀 Starting Magento SQL Import...\n');
            
            $basePath = storage_path('app/magento-sql/');
            $limit = $this->option('full') ? null : (int) $this->option('limit');
            
            $this->info("📊 Settings:");
            $this->line("   • Limit: " . ($limit ? "$limit rows" : "UNLIMITED"));
            $this->line("   • Path: {$basePath}");
            $this->newLine();
            
            if (!is_dir($basePath)) {
                $this->error("❌ Folder not found!");
                return 1;
            }
            
            if (!$limit && !$this->confirm('⚠️  Import ALL data?')) {
                return 0;
            }
            
            // Import
            $this->line("\n[1/3] 📁 Categories...");
            $this->importCategories($basePath, $limit);
            
            $this->line("\n[2/3] 📦 Products...");
            $this->importProducts($basePath, $limit);
            
            $this->line("\n[3/3] 🔗 Relations...");
            $this->importRelations($basePath, $limit);
            
            // Summary
            $this->newLine();
            $this->info('✅ Complete!');
            $this->line("   Categories: $this->categoryCount");
            $this->line("   Products: $this->productCount");
            $this->line("   Errors: $this->errorCount");
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error('❌ ' . $e->getMessage());
            return 1;
        }
    }
    
    /**
     * Import categories
     */
    private function importCategories($basePath, $limit = null)
    {
        try {
            $file = $basePath . 'catalog_category_entity.sql';
            if (!file_exists($file)) return;
            
            $data = file_get_contents($file);
            $rows = $this->extractInsertRows($data);
            
            if (empty($rows)) {
                $this->warn('   No data found');
                return;
            }
            
            if ($limit) $rows = array_slice($rows, 0, $limit);
            
            $nameData = file_get_contents($basePath . 'catalog_category_entity_varchar.sql');
            $names = $this->extractNameData($nameData);
            
            $bar = $this->output->createProgressBar(count($rows));
            
            foreach ($rows as $row) {
                try {
                    $id = $row[0];
                    
                    if ($id == 1) {
                        $bar->advance();
                        continue;
                    }
                    
                    $name = $names[$id] ?? null;
                    if (!$name) {
                        $bar->advance();
                        continue;
                    }
                    
                    if (Category::where('slug', Str::slug($name))->exists()) {
                        $this->categoryMap[$id] = Category::where('slug', Str::slug($name))->first()->id;
                        $bar->advance();
                        continue;
                    }
                    
                    $parentId = null;
                    if (isset($this->categoryMap[$row[2]]) && $row[2] != 0) {
                        $parentId = $this->categoryMap[$row[2]];
                    }
                    
                    $cat = Category::create([
                        'parent_id' => $parentId,
                        'name' => $name,
                        'slug' => Str::slug($name),
                        'meta_title' => $name,
                        'meta_description' => "Browse {$name}",
                    ]);
                    
                    $this->categoryMap[$id] = $cat->id;
                    $this->categoryCount++;
                    
                } catch (\Exception $e) {
                    $this->errorCount++;
                }
                
                $bar->advance();
            }
            
            $bar->finish();
            $this->info("\n   ✓ $this->categoryCount imported");
            
        } catch (\Exception $e) {
            $this->error("\n   ✗ " . $e->getMessage());
        }
    }
    
    /**
     * Import products
     */
    private function importProducts($basePath, $limit = null)
    {
        try {
            $file = $basePath . 'catalog_product_entity.sql';
            if (!file_exists($file)) return;
            
            $data = file_get_contents($file);
            $rows = $this->extractInsertRows($data);
            
            if (empty($rows)) {
                $this->warn('   No data found');
                return;
            }
            
            if ($limit) $rows = array_slice($rows, 0, $limit);
            
            // Load all attribute data
            $nameData = file_get_contents($basePath . 'catalog_product_entity_varchar.sql');
            $priceData = file_exists($basePath . 'catalog_product_entity_decimal.sql') 
                ? file_get_contents($basePath . 'catalog_product_entity_decimal.sql') 
                : '';
            $descData = file_exists($basePath . 'catalog_product_entity_text.sql')
                ? file_get_contents($basePath . 'catalog_product_entity_text.sql')
                : '';
            
            $bar = $this->output->createProgressBar(count($rows));
            
            foreach ($rows as $row) {
                try {
                    $id = $row[0];
                    
                    $name = $this->extractAttribute($nameData, $id, 71);
                    $sku = $this->extractAttribute($nameData, $id, 64);
                    
                    if (!$name || !$sku) {
                        $bar->advance();
                        continue;
                    }
                    
                    if (Product::where('sku', $sku)->exists()) {
                        $bar->advance();
                        continue;
                    }
                    
                    $price = $this->extractAttribute($priceData, $id, 75);
                    $desc = $this->extractAttribute($descData, $id, 72);
                    
                    Product::create([
                        'title' => $name,
                        'slug' => Str::slug($name . '-' . $sku),
                        'sku' => $sku,
                        'price' => $price ?? 0,
                        'small_description' => Str::limit($desc, 255),
                        'big_description' => $desc,
                        'stock' => 0,
                        'is_featured' => false,
                    ]);
                    
                    $this->productCount++;
                    
                } catch (\Exception $e) {
                    $this->errorCount++;
                }
                
                $bar->advance();
            }
            
            $bar->finish();
            $this->info("\n   ✓ $this->productCount imported");
            
        } catch (\Exception $e) {
            $this->error("\n   ✗ " . $e->getMessage());
        }
    }
    
    /**
     * Import relations
     */
    private function importRelations($basePath, $limit = null)
    {
        try {
            $file = $basePath . 'catalog_category_product.sql';
            if (!file_exists($file)) {
                $this->warn('   File not found');
                return;
            }
            
            $data = file_get_contents($file);
            $rows = $this->extractInsertRows($data);
            
            if (empty($rows)) {
                $this->warn('   No data found');
                return;
            }
            
            if ($limit) $rows = array_slice($rows, 0, $limit * 5);
            
            // Load product SKUs
            $varcharData = file_get_contents($basePath . 'catalog_product_entity_varchar.sql');
            
            $bar = $this->output->createProgressBar(count($rows));
            
            foreach ($rows as $row) {
                try {
                    $productId = $row[1];
                    $categoryId = $row[0];
                    
                    $sku = $this->extractAttribute($varcharData, $productId, 64);
                    
                    if (!$sku) {
                        $bar->advance();
                        continue;
                    }
                    
                    $product = Product::where('sku', $sku)->first();
                    
                    if ($product && isset($this->categoryMap[$categoryId])) {
                        $product->update(['category_id' => $this->categoryMap[$categoryId]]);
                    }
                    
                } catch (\Exception $e) {
                    $this->errorCount++;
                }
                
                $bar->advance();
            }
            
            $bar->finish();
            $this->info("\n   ✓ Relations done");
            
        } catch (\Exception $e) {
            $this->error("\n   ✗ " . $e->getMessage());
        }
    }
    
    /**
     * Extract INSERT rows from SQL
     */
    private function extractInsertRows($content)
    {
        // Remove comments and SET statements
        $content = preg_replace('/^--.*$/m', '', $content);
        $content = preg_replace('/^SET .*$/m', '', $content);
        
        // Find INSERT statement
        if (!preg_match('/INSERT INTO `?[a-z_]+`? \((.*?)\) VALUES\s+(.*?);/is', $content, $matches)) {
            return [];
        }
        
        $values = $matches[2];
        
        // Parse rows - handle multi-line format
        $rows = [];
        
        // Split by ),( to get individual rows
        preg_match_all('/\(([^)]+)\)/s', $values, $matches);
        
        foreach ($matches[1] as $rowData) {
            $values = $this->parseRowValues($rowData);
            if (!empty($values)) {
                $rows[] = $values;
            }
        }
        
        return $rows;
    }
    
    /**
     * Parse row values
     */
    private function parseRowValues($rowData)
    {
        $values = [];
        $current = '';
        $inQuotes = false;
        
        for ($i = 0; $i < strlen($rowData); $i++) {
            $char = $rowData[$i];
            
            if ($char === "'" && ($i === 0 || $rowData[$i-1] !== '\\')) {
                $inQuotes = !$inQuotes;
                $current .= $char;
            } elseif ($char === ',' && !$inQuotes) {
                $values[] = trim($current, " '");
                $current = '';
            } else {
                $current .= $char;
            }
        }
        
        if ($current) {
            $values[] = trim($current, " '");
        }
        
        return $values;
    }
    
    /**
     * Extract attribute value for entity
     */
    private function extractAttribute($data, $entityId, $attributeId)
    {
        if (empty($data)) return null;
        
        // Pattern: (entity_id, attribute_id, value)
        $pattern = "/\({$entityId},{$attributeId},'([^']*)'/";
        
        if (preg_match($pattern, $data, $matches)) {
            return $matches[1] ?? null;
        }
        
        return null;
    }
    
    /**
     * Extract names for categories
     */
    private function extractNameData($data)
    {
        $names = [];
        
        // Pattern: (entity_id, 33, name_value)
        preg_match_all("/\(([0-9]+),33,'([^']*)'/", $data, $matches);
        
        for ($i = 0; $i < count($matches[0]); $i++) {
            $names[$matches[1][$i]] = $matches[2][$i];
        }
        
        return $names;
    }
}