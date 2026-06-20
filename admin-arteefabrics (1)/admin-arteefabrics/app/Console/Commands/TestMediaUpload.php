<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class TestMediaUpload extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'media:test-upload {filename} {--duplicate}';

    /**
     * The console command description.
     */
    protected $description = 'Test WordPress-like media upload functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filename = $this->argument('filename');
        $testDuplicate = $this->option('duplicate');

        $this->info("Testing WordPress-like media upload...");
        $this->info("Filename: {$filename}");

        // Simulate the filename processing
        $originalName = pathinfo($filename, PATHINFO_FILENAME);
        $extension = pathinfo($filename, PATHINFO_EXTENSION);

        $this->info("Original name: {$originalName}");
        $this->info("Extension: {$extension}");

        // Test sanitization
        $sanitized = $this->sanitizeFileName($originalName);
        $this->info("Sanitized: {$sanitized}");

        // Test duplicate handling
        if ($testDuplicate) {
            $this->info("\nTesting duplicate handling:");
            for ($i = 0; $i < 5; $i++) {
                $uniqueName = $this->generateUniqueFileName($sanitized, $extension);
                $this->info("Attempt {$i}: {$uniqueName}");

                // Simulate adding to database
                $this->simulateFileExists($uniqueName);
            }
        }

        // Test WordPress path
        $yearMonth = now()->format('Y/m');
        $wordpressPath = "uploads/{$yearMonth}/{$sanitized}.{$extension}";
        $this->info("WordPress path: {$wordpressPath}");

        $this->info("\n✅ Test completed!");
    }

    private function sanitizeFileName($filename)
    {
        $filename = strtolower($filename);
        $filename = preg_replace('/[^a-z0-9-_]/', '-', $filename);
        $filename = preg_replace('/-+/', '-', $filename);
        $filename = trim($filename, '-');
        return $filename;
    }

    private static $simulatedFiles = [];

    private function generateUniqueFileName($originalName, $extension)
    {
        $fileName = $originalName . '.' . $extension;
        $counter = 1;

        while (in_array($fileName, self::$simulatedFiles)) {
            $fileName = $originalName . '-' . $counter . '.' . $extension;
            $counter++;
        }

        return $fileName;
    }

    private function simulateFileExists($fileName)
    {
        self::$simulatedFiles[] = $fileName;
    }
}
