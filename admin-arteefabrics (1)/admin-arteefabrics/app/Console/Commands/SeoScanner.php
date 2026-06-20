<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Vormkracht10\LaravelSeoScanner\LaravelSeoScanner;

class SeoScanner extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seo:scan {url?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scan website for SEO issues';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $url = $this->argument('url') ?: config('app.url');
        
        $this->info('Starting SEO scan for: ' . $url);
        
        try {
            $scanner = new LaravelSeoScanner();
            $results = $scanner->scan($url);
            
            $this->displayResults($results);
            
        } catch (\Exception $e) {
            $this->error('SEO scan failed: ' . $e->getMessage());
        }
    }
    
    /**
     * Display scan results
     */
    private function displayResults($results)
    {
        $this->newLine();
        $this->info('SEO Scan Results:');
        $this->newLine();
        
        // Display issues by severity
        $this->displayIssues('Critical Issues', $results['critical'] ?? []);
        $this->displayIssues('High Priority Issues', $results['high'] ?? []);
        $this->displayIssues('Medium Priority Issues', $results['medium'] ?? []);
        $this->displayIssues('Low Priority Issues', $results['low'] ?? []);
        
        // Display summary
        $this->newLine();
        $this->info('Summary:');
        $this->line('Total Issues: ' . count($results['all'] ?? []));
        $this->line('Critical: ' . count($results['critical'] ?? []));
        $this->line('High: ' . count($results['high'] ?? []));
        $this->line('Medium: ' . count($results['medium'] ?? []));
        $this->line('Low: ' . count($results['low'] ?? []));
    }
    
    /**
     * Display issues by category
     */
    private function displayIssues($title, $issues)
    {
        if (empty($issues)) {
            return;
        }
        
        $this->warn($title . ':');
        foreach ($issues as $issue) {
            $this->line('  • ' . $issue['message']);
            if (isset($issue['suggestion'])) {
                $this->line('    Suggestion: ' . $issue['suggestion']);
            }
        }
        $this->newLine();
    }
} 