<?php $__env->startSection('title', 'SEO Management'); ?>

<?php $__env->startPush('styles'); ?>
    <style>
        .code-textarea {
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
            font-size: 0.875rem;
            line-height: 1.4;
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .card-header h5 {
            margin: 0;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
        }

        .badge-feature {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid mt-4">
        <div class="row mb-3">
            <div class="col">
                <h1 class="h3">SEO Management</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">SEO Management</li>
                    </ol>
                </nav>
            </div>
        </div>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
            <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <form method="POST" action="<?php echo e(route('admin.seo.update')); ?>">
            <?php echo csrf_field(); ?>
            <!--         
            <div class="card mb-4">
                <div class="card-header">Meta Tags</div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Meta Title</label>
                        <input type="text" name="meta_title" class="form-control" value="<?php echo e($settings->meta_title); ?>">
                    </div>
                    <div class="form-group">
                        <label>Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="3"><?php echo e($settings->meta_description); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Meta Keywords</label>
                        <textarea name="meta_keywords" class="form-control" rows="3"><?php echo e($settings->meta_keywords); ?></textarea>
                    </div>
                </div>
            </div> -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-code-slash me-2"></i>Header & Footer Code Injection
                    </h5>
                    <small class="text-muted">Add custom scripts, analytics, or meta tags to your site's header and
                        footer</small>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-file-earmark-code me-1"></i>Header Code
                                </label>
                                <small class="form-text text-muted d-block mb-2">
                                    Code will be inserted in the &lt;head&gt; section. Perfect for:
                                    <br>• Google Analytics, Facebook Pixel
                                    <br>• Meta tags, Open Graph tags
                                    <br>• CSS styles, font imports
                                </small>
                                <textarea name="header_code" class="form-control code-textarea" rows="8" placeholder="<!-- Add your header code here -->
    <script>
      // Google Analytics
      gtag('config', 'GA_MEASUREMENT_ID');
    </script>

    <meta property="og:image" content="your-image.jpg"><?php echo e($settings->header_code ?? ''); ?></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-4">
                                <label class="form-label fw-bold">
                                    <i class="bi bi-file-earmark-code me-1"></i>Footer Code
                                </label>
                                <small class="form-text text-muted d-block mb-2">
                                    Code will be inserted before the closing &lt;/body&gt; tag. Perfect for:
                                    <br>• Chat widgets, support scripts
                                    <br>• JavaScript tracking codes
                                    <br>• Performance optimization scripts
                                </small>
                                <textarea name="footer_code" class="form-control code-textarea" rows="8" placeholder="<!-- Add your footer code here -->
    <script>
      // Chat widget or tracking
      console.log('Footer script loaded');
    </script>"><?php echo e($settings->footer_code ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Security Note:</strong> Only add trusted code. Malicious scripts can compromise your site's
                        security.
                    </div>

                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Performance Tip:</strong> Minimize code in header to improve page load speed. Consider
                        async/defer attributes for scripts.
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">File Management</div>
                <div class="card-body">
                    <div class="form-group">
                        <label>robots.txt</label>
                        <textarea name="robots_txt" class="form-control"
                            rows="5"><?php echo e(file_exists(public_path('robots.txt')) ? file_get_contents(public_path('robots.txt')) : $settings->robots_txt); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>.htaccess</label>
                        <textarea name="htaccess" class="form-control"
                            rows="10"><?php echo e(file_exists(public_path('.htaccess')) ? file_get_contents(public_path('.htaccess')) : $settings->htaccess); ?></textarea>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Webmaster Tools</div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Google Verification Code</label>
                        <input type="text" name="google_verification" class="form-control"
                            value="<?php echo e($settings->google_verification); ?>">
                    </div>
                    <div class="form-group">
                        <label>Bing Verification Code</label>
                        <input type="text" name="bing_verification" class="form-control"
                            value="<?php echo e($settings->bing_verification); ?>">
                    </div>
                    <div class="form-group">
                        <label>Yandex Verification Code</label>
                        <input type="text" name="yandex_verification" class="form-control"
                            value="<?php echo e($settings->yandex_verification); ?>">
                    </div>
                    <div class="form-group">
                        <label>Baidu Verification Code</label>
                        <input type="text" name="baidu_verification" class="form-control"
                            value="<?php echo e($settings->baidu_verification); ?>">
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">Company/Personal Info</div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Company Information (JSON)</label>
                        <textarea name="company_info" class="form-control" rows="5"><?php echo e($settings->company_info); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Personal Information (JSON)</label>
                        <textarea name="personal_info" class="form-control"
                            rows="5"><?php echo e($settings->personal_info); ?></textarea>
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Save SEO Settings
                    </button>
                </div>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\p\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/admin/seo/index.blade.php ENDPATH**/ ?>