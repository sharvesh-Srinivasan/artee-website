<?php

return [
  /*
   * The disk on which to store added files and derived images by default. Choose
   * one or more of the disks you've configured in config/filesystems.php.
   */
  'disk_name' => env('MEDIA_DISK', 'bunnycdn'),

  /*
   * The maximum file size of an item in bytes.
   * Adding a larger file will result in an exception.
   */
  'max_file_size' => 1024 * 1024 * 10, // 10MB

  /*
   * This queue will be used to generate derived and responsive images.
   * Leave empty to use the default queue.
   */
  'queue_name' => '',

  /*
   * By default all conversions will be performed on a queue.
   */
  'queue_conversions_by_default' => env('QUEUE_CONVERSIONS_BY_DEFAULT', true),

  /*
   * The fully qualified class name of the media model.
   */
  'media_model' => Spatie\MediaLibrary\MediaCollections\Models\Media::class,

  /*
   * The fully qualified class name of the model used for temporary uploads.
   */
  'temporary_upload_model' => Spatie\MediaLibrary\MediaCollections\Models\Media::class,

  /*
   * When enabled, media collections will be serializable.
   */
  'enable_collection_serialization' => false,

  /*
   * The engine that should be used to optimize images.
   */
  'image_optimizers' => [
    Spatie\ImageOptimizer\Optimizers\Jpegoptim::class => [
      '-m85', // Set maximum quality to 85%
      '--strip-all',  // This strips out all text information such as comments and EXIF data
      '--all-progressive', // This will make sure the resulting image is a progressive one
    ],

    Spatie\ImageOptimizer\Optimizers\Pngquant::class => [
      '--force', // Required parameter for this package
    ],

    Spatie\ImageOptimizer\Optimizers\Optipng::class => [
      '-i0', // This will result in a non-interlaced, progressive scanned image
      '-o2',  // This set the optimization level to two (multiple IDAT compression trials)
      '-quiet', // This will result in a quiet output
    ],

    Spatie\ImageOptimizer\Optimizers\Svgo::class => [
      '--disable=cleanupIDs', // Disabling because it is known to cause troubles
    ],

    Spatie\ImageOptimizer\Optimizers\Gifsicle::class => [
      '-b', // Required parameter for this package
      '-O3', // This produces the slowest but best results
    ],

    Spatie\ImageOptimizer\Optimizers\Cwebp::class => [
      '-m',
      '6', // For the slowest compression method in order to get the best compression.
      '-pass',
      '10', // Analyze the image up to 10 times.
      '-mt', // Use multi-threading for faster encoding.
      '-q',
      '90', //Quality factor.
    ],
  ],

  /*
   * These generators will be used to create an image of media files.
   */
  'image_generators' => [
    Spatie\MediaLibrary\Conversions\ImageGenerators\Image::class,
    Spatie\MediaLibrary\Conversions\ImageGenerators\Webp::class,
    Spatie\MediaLibrary\Conversions\ImageGenerators\Pdf::class,
    Spatie\MediaLibrary\Conversions\ImageGenerators\Svg::class,
    Spatie\MediaLibrary\Conversions\ImageGenerators\Video::class,
  ],

  /*
   * The path generator that will be used for storing files.
   * WordPress-like path structure: uploads/YYYY/MM/
   */
  'path_generator' => App\Media\WordPressPathGenerator::class,

  /*
   * Here you can override the class names of the jobs used by this package. Make sure
   * your custom jobs extend the ones provided by the package.
   */
  'jobs' => [
    'perform_conversions' => Spatie\MediaLibrary\Conversions\Jobs\PerformConversionsJob::class,
    'generate_responsive_images' => Spatie\MediaLibrary\ResponsiveImages\Jobs\GenerateResponsiveImagesJob::class,
  ],

  /*
   * When using the addMediaFromUrl method on a model, this class will be called. Leave empty
   * to use the default downloader.
   */
  'media_downloader' => Spatie\MediaLibrary\Downloaders\DefaultDownloader::class,

  'remote' => [
    /*
     * Any extra headers that should be included when uploading media to
     * a remote disk. Even though supported headers may vary between
     * different drivers, a sensible default has been provided.
     *
     * Supported by S3: CacheControl, Expires, ServerSideEncryption,
     * ServerSideEncryptionCustomerAlgorithm, ServerSideEncryptionCustomerKey,
     * ServerSideEncryptionCustomerKeyMD5, ServerSideEncryptionContext
     */
    'extra_headers' => [
      'CacheControl' => 'max-age=604800',
    ],
  ],

  'responsive_images' => [
    /*
     * This class is responsible for generating responsive images for media objects.
     */
    'width_calculator' => Spatie\MediaLibrary\ResponsiveImages\WidthCalculator\FileSizeOptimizedWidthCalculator::class,

    /*
     * By default, responsive images will be generated for all images. You can customize this behaviour
     * by passing a callable to `performOnCollections`. This callable will get the media instance as
     * its first parameter and should return `true` if you want to add responsive images, `false` if not.
     */
    'use_tiny_placeholders' => true,

    /*
     * This class will generate the tiny placeholder used for progressive image loading. By default
     * the `TinyPlaceholderGenerator` will be used, which will generate a tiny blurred jpg image.
     */
    'tiny_placeholder_generator' => Spatie\MediaLibrary\ResponsiveImages\TinyPlaceholderGenerator\Blurred::class,
  ],

  /*
   * When urls to files get generated, this class will be called. Use the default
   * if your files are stored locally above the site root or on s3.
   */
  'url_generator' => Spatie\MediaLibrary\Support\UrlGenerator\DefaultUrlGenerator::class,

  'disks' => [
    'media' => 'bunnycdn', // Use BunnyCDN disk
  ],
];