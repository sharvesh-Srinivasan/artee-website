<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FrontendSitemapService;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate {--stats : Show sitemap statistics}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate sitemap for the React frontend';

    protected $sitemapService;

    public function __construct(FrontendSitemapService $sitemapService)
    {
        parent::__construct();
        $this->sitemapService = $sitemapService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if ($this->option('stats')) {
            $this->showStats();
            return 0;
        }

        $this->info('Generating sitemap for React frontend...');

        try {
            $this->sitemapService->generate();

            $this->info('✅ Sitemap generated successfully!');
            $this->info('📁 File location: ' . $this->sitemapService->getSitemapPath());
            $this->info('🌐 Frontend URL: ' . $this->sitemapService->getSitemapUrl());
            
            // Show stats after generation
            $this->showStats();
            
            return 0;
        } catch (\Exception $e) {
            $this->error('❌ Failed to generate sitemap: ' . $e->getMessage());
            return 1;
        }
    }

    /**
     * Show sitemap statistics
     */
    protected function showStats()
    {
        $stats = $this->sitemapService->getSitemapStats();
        
        $this->info('📊 Sitemap Statistics:');
        $this->line('   Exists: ' . ($stats['exists'] ? '✅ Yes' : '❌ No'));
        
        if ($stats['exists']) {
            $this->line('   URL Count: ' . $stats['url_count']);
            $this->line('   File Size: ' . $this->formatBytes($stats['file_size']));
            $this->line('   Last Modified: ' . $stats['last_modified']->format('Y-m-d H:i:s'));
            $this->line('   Frontend URL: ' . $stats['frontend_url']);
        }
    }

    /**
     * Format bytes to human readable format
     */
    protected function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
} 