<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CreateTestMedia extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'media:create-test {count=50}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create test media records for pagination testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = $this->argument('count');
        $user = User::first();

        if (!$user) {
            $this->error('No user found in the database!');
            return 1;
        }

        $this->info("Creating {$count} test media records...");
        $bar = $this->output->createProgressBar($count);

        $sampleImages = [
            'sample1.jpg' => ['width' => 1920, 'height' => 1080],
            'sample2.jpg' => ['width' => 1280, 'height' => 720],
            'sample3.mp4' => ['duration' => 120],
            'sample4.mp4' => ['duration' => 180],
        ];

        for ($i = 1; $i <= $count; $i++) {
            $isVideo = rand(0, 1) === 1;
            $fileName = $isVideo ? 'sample' . rand(3, 4) . '.mp4' : 'sample' . rand(1, 2) . '.jpg';
            $fileSize = rand(500000, 5000000); // Random size between 500KB and 5MB
            
            $media = new Media();
            $media->model_type = get_class($user);
            $media->model_id = $user->id;
            $media->uuid = Str::uuid();
            $media->collection_name = 'media';
            $media->name = "Test Media {$i}";
            $media->file_name = "test_media_{$i}_{$fileName}";
            $media->mime_type = $isVideo ? 'video/mp4' : 'image/jpeg';
            $media->disk = 'bunnycdn';
            $media->conversions_disk = 'bunnycdn';
            $media->size = $fileSize;
            $media->manipulations = [];
            $media->custom_properties = [
                'upload_date' => Carbon::now()->subHours(rand(1, 100))->format('Y-m-d H:i:s'),
                'original_filename' => $fileName,
                'wordpress_path' => date('Y/m') . '/' . $fileName,
                'file_type' => $isVideo ? 'video' : 'image',
                'cdn_url' => 'https://example.bunnycdn.com/media/' . date('Y/m') . '/' . $fileName
            ];

            // Add dimensions for images or duration for videos
            if ($isVideo) {
                $media->custom_properties['duration'] = $sampleImages[$fileName]['duration'];
            } else {
                $media->custom_properties['width'] = $sampleImages[$fileName]['width'];
                $media->custom_properties['height'] = $sampleImages[$fileName]['height'];
            }

            $media->generated_conversions = [];
            $media->responsive_images = [];
            $media->order_column = $i;
            $media->created_at = Carbon::now()->subHours(rand(1, 100));
            $media->updated_at = Carbon::now();
            $media->save();

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Test media records created successfully!');
        $this->info('You can now test pagination in the media library.');
        
        return 0;
    }
} 