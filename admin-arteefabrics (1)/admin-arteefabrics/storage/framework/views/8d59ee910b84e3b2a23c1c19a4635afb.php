<?php $__env->startSection('title', 'Settings'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Site Settings</h3>
                    </div>

                    <div class="card-body">
                        <?php if(session('success')): ?>
                            <div class="alert alert-success">
                                <?php echo e(session('success')); ?>

                            </div>
                        <?php endif; ?>

                        <form method="POST" action="<?php echo e(route('admin.settings.store')); ?>">
                            <?php echo csrf_field(); ?>

                            <ul class="nav nav-tabs" id="settingsTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="general-tab" data-bs-toggle="tab"
                                        data-bs-target="#general" type="button" role="tab" aria-controls="general"
                                        aria-selected="true">General</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="about-tab" data-bs-toggle="tab" data-bs-target="#about"
                                        type="button" role="tab" aria-controls="about" aria-selected="false">About
                                        Us</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="testimonials-tab" data-bs-toggle="tab" data-bs-target="#testimonials"
                                        type="button" role="tab" aria-controls="testimonials" aria-selected="false">Testimonials</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="brands-tab" data-bs-toggle="tab" data-bs-target="#brands"
                                        type="button" role="tab" aria-controls="brands" aria-selected="false">Brands</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="team-tab" data-bs-toggle="tab" data-bs-target="#team"
                                        type="button" role="tab" aria-controls="team" aria-selected="false">Team</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="features-tab" data-bs-toggle="tab" data-bs-target="#features"
                                        type="button" role="tab" aria-controls="features" aria-selected="false">Features</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact"
                                        type="button" role="tab" aria-controls="contact" aria-selected="false">Contact</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="terms-tab" data-bs-toggle="tab" data-bs-target="#terms"
                                        type="button" role="tab" aria-controls="terms" aria-selected="false">Terms of
                                        Use</button>
                                </li>
                            </ul>

                            <div class="tab-content p-3" id="settingsTabContent">
                                <!-- General Settings Tab -->
                                <div class="tab-pane fade show active" id="general" role="tabpanel"
                                    aria-labelledby="general-tab">
                                    <div class="form-group mb-3">
                                        <label>Site Title</label>
                                        <input type="text" name="settings[site_title]" class="form-control"
                                            value="<?php echo e(\App\Models\Setting::get('site_title', '')); ?>">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label>Site Description</label>
                                        <textarea name="settings[site_description]" class="form-control"
                                            rows="2"><?php echo e(\App\Models\Setting::get('site_description', '')); ?></textarea>
                                    </div>

                                    <div class="form-group mb-3">
                                        <label>Top Bar</label>
                                        <input type="text" name="settings[top_bar]" class="form-control"
                                            value="<?php echo e(\App\Models\Setting::get('top_bar', '')); ?>">
                                    </div>
                                </div>

                                <!-- About Page Tab -->
                                <div class="tab-pane fade" id="about" role="tabpanel" aria-labelledby="about-tab">
                                    <h5 class="mb-3">About Us Section</h5>

                                    <!-- Page Title and Image -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">Main Content</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group mb-3">
                                                <label>Page Title</label>
                                                <input type="text" name="settings[about_page_title]" class="form-control"
                                                    value="<?php echo e(\App\Models\Setting::get('about_page_title', 'Modave – Offering rare and beautiful items worldwide')); ?>">
                                            </div>
                                            <div class="form-group">
                                                <label>About Image URL</label>
                                                <input type="url" name="settings[about_image_url]" class="form-control"
                                                    value="<?php echo e(\App\Models\Setting::get('about_image_url', '/images/banner/about-us.jpg')); ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Introduction Section -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">1. Introduction</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Content</label>
                                                <textarea name="settings[about_section_1_content]"
                                                    class="form-control editor"
                                                    rows="5"><?php echo e(\App\Models\Setting::get('about_section_1_content', '')); ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Our Vision Section -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">2. Our Vision</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Content</label>
                                                <textarea name="settings[about_section_2_content]"
                                                    class="form-control editor"
                                                    rows="5"><?php echo e(\App\Models\Setting::get('about_section_2_content', '')); ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- What Sets Us Apart Section -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">3. What Sets Us Apart</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Content</label>
                                                <textarea name="settings[about_section_3_content]"
                                                    class="form-control editor"
                                                    rows="5"><?php echo e(\App\Models\Setting::get('about_section_3_content', '')); ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Our Commitment Section -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">4. Our Commitment</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Content</label>
                                                <textarea name="settings[about_section_4_content]"
                                                    class="form-control editor"
                                                    rows="5"><?php echo e(\App\Models\Setting::get('about_section_4_content', '')); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Testimonials Tab -->
                                <div class="tab-pane fade" id="testimonials" role="tabpanel" aria-labelledby="testimonials-tab">
                                    <h5 class="mb-3">Testimonials Section</h5>

                                    <!-- Section Settings -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">Section Settings</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group mb-3">
                                                <label>Section Title</label>
                                                <input type="text" name="settings[testimonials_section_title]" class="form-control"
                                                    value="<?php echo e(\App\Models\Setting::get('testimonials_section_title', 'Customer Review')); ?>">
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                    name="settings[testimonials_section_enabled]" value="1"
                                                    <?php echo e(\App\Models\Setting::get('testimonials_section_enabled', '1') ? 'checked' : ''); ?>>
                                                <label class="form-check-label">
                                                    Enable Testimonials Section
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Testimonials Repeater -->
                                    <div class="card">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">Testimonials</h6>
                                            <button type="button" class="btn btn-sm btn-primary" onclick="addTestimonial()">
                                                Add Testimonial
                                            </button>
                                        </div>
                                        <div class="card-body">
                                            <div id="testimonials-container">
                                                <?php
                                                    $testimonials = json_decode(\App\Models\Setting::get('testimonials_items', '[]'), true) ?: [];
                                                ?>
                                                
                                                <?php $__empty_1 = true; $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                    <div class="testimonial-item border p-3 mb-3" data-index="<?php echo e($index); ?>">
                                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                                            <h6>Testimonial #<?php echo e($index + 1); ?></h6>
                                                            <button type="button" class="btn btn-sm btn-danger" onclick="removeTestimonial(<?php echo e($index); ?>)">
                                                                Remove
                                                            </button>
                                                        </div>
                                                        
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group mb-3">
                                                                    <label>Title</label>
                                                                    <input type="text" name="testimonials[<?php echo e($index); ?>][title]" 
                                                                        class="form-control" value="<?php echo e($testimonial['title'] ?? ''); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group mb-3">
                                                                    <label>Author</label>
                                                                    <input type="text" name="testimonials[<?php echo e($index); ?>][author]" 
                                                                        class="form-control" value="<?php echo e($testimonial['author'] ?? ''); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="form-group mb-3">
                                                            <label>Review Text</label>
                                                            <textarea name="testimonials[<?php echo e($index); ?>][text]" class="form-control" 
                                                                rows="3"><?php echo e($testimonial['text'] ?? ''); ?></textarea>
                                                        </div>
                                                        
                                                        <div class="row">
                                                            <div class="col-sm-4">
                                                                <div class="form-group mb-3">
                                                                    <label>Stars (1-5)</label>
                                                                    <select name="testimonials[<?php echo e($index); ?>][stars]" class="form-control">
                                                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                                                            <option value="<?php echo e($i); ?>" 
                                                                                <?php echo e(($testimonial['stars'] ?? 5) == $i ? 'selected' : ''); ?>>
                                                                                <?php echo e($i); ?> Star<?php echo e($i > 1 ? 's' : ''); ?>

                                                                            </option>
                                                                        <?php endfor; ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group mb-3">
                                                                    <label>Order</label>
                                                                    <input type="number" name="testimonials[<?php echo e($index); ?>][order]" 
                                                                        class="form-control" value="<?php echo e($testimonial['order'] ?? $index + 1); ?>" min="1">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <div class="form-group mb-3">
                                                                    <div class="form-check mt-4">
                                                                        <input class="form-check-input" type="checkbox" 
                                                                            name="testimonials[<?php echo e($index); ?>][enabled]" value="1"
                                                                            <?php echo e(($testimonial['enabled'] ?? true) ? 'checked' : ''); ?>>
                                                                        <label class="form-check-label">Enabled</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <input type="hidden" name="testimonials[<?php echo e($index); ?>][id]" 
                                                            value="<?php echo e($testimonial['id'] ?? $index + 1); ?>">
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                    <p class="text-muted">No testimonials added yet. Click "Add Testimonial" to get started.</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Brands Tab -->
                                <div class="tab-pane fade" id="brands" role="tabpanel" aria-labelledby="brands-tab">
                                    <h5 class="mb-3">Brands Section</h5>

                                    <!-- Section Settings -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">Section Settings</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                    name="settings[brands_section_enabled]" value="1"
                                                    <?php echo e(\App\Models\Setting::get('brands_section_enabled', '1') ? 'checked' : ''); ?>>
                                                <label class="form-check-label">
                                                    Enable Brands Section
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Brands Repeater -->
                                    <div class="card">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">Brands</h6>
                                            <button type="button" class="btn btn-sm btn-primary" onclick="addBrand()">
                                                Add Brand
                                            </button>
                                        </div>
                                        <div class="card-body">
                                            <div id="brands-container">
                                                <?php
                                                    $brands = json_decode(\App\Models\Setting::get('brands_items', '[]'), true) ?: [];
                                                ?>
                                                
                                                <?php $__empty_1 = true; $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                    <div class="brand-item border p-3 mb-3" data-index="<?php echo e($index); ?>">
                                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                                            <h6>Brand #<?php echo e($index + 1); ?></h6>
                                                            <button type="button" class="btn btn-sm btn-danger" onclick="removeBrand(<?php echo e($index); ?>)">
                                                                Remove
                                                            </button>
                                                        </div>
                                                        
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group mb-3">
                                                                    <label>Brand Name</label>
                                                                    <input type="text" name="brands[<?php echo e($index); ?>][name]" 
                                                                        class="form-control" value="<?php echo e($brand['name'] ?? ''); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group mb-3">
                                                                    <label>Brand URL/Link</label>
                                                                    <input type="url" name="brands[<?php echo e($index); ?>][url]" 
                                                                        class="form-control" value="<?php echo e($brand['url'] ?? '#'); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="form-group mb-3">
                                                            <label>Brand Image URL</label>
                                                            <input type="url" name="brands[<?php echo e($index); ?>][image_url]" 
                                                                class="form-control" value="<?php echo e($brand['image_url'] ?? ''); ?>">
                                                            <small class="form-text text-muted">Upload image to your server or use external URL</small>
                                                        </div>
                                                        
                                                        <div class="row">
                                                            <div class="col-md-3">
                                                                <div class="form-group mb-3">
                                                                    <label>Image Width (px)</label>
                                                                    <input type="number" name="brands[<?php echo e($index); ?>][width]" 
                                                                        class="form-control" value="<?php echo e($brand['width'] ?? 120); ?>" min="1">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="form-group mb-3">
                                                                    <label>Image Height (px)</label>
                                                                    <input type="number" name="brands[<?php echo e($index); ?>][height]" 
                                                                        class="form-control" value="<?php echo e($brand['height'] ?? 60); ?>" min="1">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="form-group mb-3">
                                                                    <label>Order</label>
                                                                    <input type="number" name="brands[<?php echo e($index); ?>][order]" 
                                                                        class="form-control" value="<?php echo e($brand['order'] ?? $index + 1); ?>" min="1">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <div class="form-group mb-3">
                                                                    <div class="form-check mt-4">
                                                                        <input class="form-check-input" type="checkbox" 
                                                                            name="brands[<?php echo e($index); ?>][enabled]" value="1"
                                                                            <?php echo e(($brand['enabled'] ?? true) ? 'checked' : ''); ?>>
                                                                        <label class="form-check-label">Enabled</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <input type="hidden" name="brands[<?php echo e($index); ?>][id]" 
                                                            value="<?php echo e($brand['id'] ?? $index + 1); ?>">
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                    <p class="text-muted">No brands added yet. Click "Add Brand" to get started.</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Team Tab -->
                                <div class="tab-pane fade" id="team" role="tabpanel" aria-labelledby="team-tab">
                                    <h5 class="mb-3">Team Section</h5>

                                    <!-- Section Settings -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">Section Settings</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group mb-3">
                                                <label>Section Title</label>
                                                <input type="text" name="settings[team_section_title]" class="form-control"
                                                    value="<?php echo e(\App\Models\Setting::get('team_section_title', 'Meet Our Teams')); ?>">
                                            </div>
                                            <div class="form-group mb-3">
                                                <label>Section Subtitle</label>
                                                <textarea name="settings[team_section_subtitle]" class="form-control" rows="2"><?php echo e(\App\Models\Setting::get('team_section_subtitle', 'Discover exceptional experiences through testimonials from our satisfied customers.')); ?></textarea>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                    name="settings[team_section_enabled]" value="1"
                                                    <?php echo e(\App\Models\Setting::get('team_section_enabled', '1') ? 'checked' : ''); ?>>
                                                <label class="form-check-label">
                                                    Enable Team Section
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Team Members Repeater -->
                                    <div class="card">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">Team Members</h6>
                                            <button type="button" class="btn btn-sm btn-primary" onclick="addTeamMember()">
                                                Add Team Member
                                            </button>
                                        </div>
                                        <div class="card-body">
                                            <div id="team-container">
                                                <?php
                                                    $teamMembers = json_decode(\App\Models\Setting::get('team_items', '[]'), true) ?: [];
                                                ?>
                                                
                                                <?php $__empty_1 = true; $__currentLoopData = $teamMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                    <div class="team-item border p-3 mb-3" data-index="<?php echo e($index); ?>">
                                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                                            <h6>Team Member #<?php echo e($index + 1); ?></h6>
                                                            <button type="button" class="btn btn-sm btn-danger" onclick="removeTeamMember(<?php echo e($index); ?>)">
                                                                Remove
                                                            </button>
                                                        </div>
                                                        
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group mb-3">
                                                                    <label>Full Name</label>
                                                                    <input type="text" name="team[<?php echo e($index); ?>][name]" 
                                                                        class="form-control" value="<?php echo e($member['name'] ?? ''); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group mb-3">
                                                                    <label>Position/Title</label>
                                                                    <input type="text" name="team[<?php echo e($index); ?>][position]" 
                                                                        class="form-control" value="<?php echo e($member['position'] ?? ''); ?>">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="form-group mb-3">
                                                            <label>Photo URL</label>
                                                            <input type="url" name="team[<?php echo e($index); ?>][image_url]" 
                                                                class="form-control" value="<?php echo e($member['image_url'] ?? ''); ?>">
                                                            <small class="form-text text-muted">Upload team member photo or use external URL</small>
                                                        </div>
                                                        
                                                        <!-- Social Media Links -->
                                                        <div class="card mb-3">
                                                            <div class="card-header">
                                                                <h6 class="mb-0">Social Media Links</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group mb-3">
                                                                            <label>Facebook URL</label>
                                                                            <input type="url" name="team[<?php echo e($index); ?>][facebook]" 
                                                                                class="form-control" value="<?php echo e($member['facebook'] ?? ''); ?>" placeholder="https://facebook.com/username">
                                                                        </div>
                                                                    </div>
                                                                    <!-- <div class="col-md-6">
                                                                        <div class="form-group mb-3">
                                                                            <label>Twitter URL</label>
                                                                            <input type="url" name="team[<?php echo e($index); ?>][twitter]" 
                                                                                class="form-control" value="<?php echo e($member['twitter'] ?? ''); ?>" placeholder="https://twitter.com/username">
                                                                        </div>
                                                                    </div> -->
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group mb-3">
                                                                            <label>Instagram URL</label>
                                                                            <input type="url" name="team[<?php echo e($index); ?>][instagram]" 
                                                                                class="form-control" value="<?php echo e($member['instagram'] ?? ''); ?>" placeholder="https://instagram.com/username">
                                                                        </div>
                                                                    </div>
                                                                    <!-- <div class="col-md-6">
                                                                        <div class="form-group mb-3">
                                                                            <label>LinkedIn URL</label>
                                                                            <input type="url" name="team[<?php echo e($index); ?>][linkedin]" 
                                                                                class="form-control" value="<?php echo e($member['linkedin'] ?? ''); ?>" placeholder="https://linkedin.com/in/username">
                                                                        </div>
                                                                    </div> -->
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group mb-3">
                                                                    <label>Order</label>
                                                                    <input type="number" name="team[<?php echo e($index); ?>][order]" 
                                                                        class="form-control" value="<?php echo e($member['order'] ?? $index + 1); ?>" min="1">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group mb-3">
                                                                    <div class="form-check mt-4">
                                                                        <input class="form-check-input" type="checkbox" 
                                                                            name="team[<?php echo e($index); ?>][enabled]" value="1"
                                                                            <?php echo e(($member['enabled'] ?? true) ? 'checked' : ''); ?>>
                                                                        <label class="form-check-label">Enabled</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <input type="hidden" name="team[<?php echo e($index); ?>][id]" 
                                                            value="<?php echo e($member['id'] ?? $index + 1); ?>">
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                    <p class="text-muted">No team members added yet. Click "Add Team Member" to get started.</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Features Tab -->
                                <div class="tab-pane fade" id="features" role="tabpanel" aria-labelledby="features-tab">
                                    <h5 class="mb-3">Features Section</h5>

                                    <!-- Section Settings -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">Section Settings</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                    name="settings[features_section_enabled]" value="1"
                                                    <?php echo e(\App\Models\Setting::get('features_section_enabled', '1') ? 'checked' : ''); ?>>
                                                <label class="form-check-label">
                                                    Enable Features Section
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Features Repeater -->
                                    <div class="card">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">Features</h6>
                                            <button type="button" class="btn btn-sm btn-primary" onclick="addFeature()">
                                                Add Feature
                                            </button>
                                        </div>
                                        <div class="card-body">
                                            <div id="features-container">
                                                <?php
                                                    $features = json_decode(\App\Models\Setting::get('features_items', '[]'), true) ?: [];
                                                ?>
                                                
                                                <?php $__empty_1 = true; $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                    <div class="feature-item border p-3 mb-3" data-index="<?php echo e($index); ?>">
                                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                                            <h6>Feature #<?php echo e($index + 1); ?></h6>
                                                            <button type="button" class="btn btn-sm btn-danger" onclick="removeFeature(<?php echo e($index); ?>)">
                                                                Remove
                                                            </button>
                                                        </div>
                                                        
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group mb-3">
                                                                    <label>Feature Title</label>
                                                                    <input type="text" name="features[<?php echo e($index); ?>][title]" 
                                                                        class="form-control" value="<?php echo e($feature['title'] ?? ''); ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group mb-3">
                                                                    <label>Icon Class</label>
                                                                    <input type="text" name="features[<?php echo e($index); ?>][icon]" 
                                                                        class="form-control" value="<?php echo e($feature['icon'] ?? ''); ?>" 
                                                                        placeholder="icon-example">
                                                                    <small class="form-text text-muted">CSS icon class name (e.g., icon-return , icon-headset , icon-sealCheck , icon-shipping )</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="form-group mb-3">
                                                            <label>Description</label>
                                                            <textarea name="features[<?php echo e($index); ?>][description]" class="form-control" 
                                                                rows="3"><?php echo e($feature['description'] ?? ''); ?></textarea>
                                                        </div>
                                                        
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="form-group mb-3">
                                                                    <label>Order</label>
                                                                    <input type="number" name="features[<?php echo e($index); ?>][order]" 
                                                                        class="form-control" value="<?php echo e($feature['order'] ?? $index + 1); ?>" min="1">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-group mb-3">
                                                                    <div class="form-check mt-4">
                                                                        <input class="form-check-input" type="checkbox" 
                                                                            name="features[<?php echo e($index); ?>][enabled]" value="1"
                                                                            <?php echo e(($feature['enabled'] ?? true) ? 'checked' : ''); ?>>
                                                                        <label class="form-check-label">Enabled</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <input type="hidden" name="features[<?php echo e($index); ?>][id]" 
                                                            value="<?php echo e($feature['id'] ?? $index + 1); ?>">
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                    <p class="text-muted">No features added yet. Click "Add Feature" to get started.</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Contact Tab -->
                                <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                                    <h5 class="mb-3">Contact Section</h5>

                                    <!-- Section Settings -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">Section Settings</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label>Contact Form Title</label>
                                                        <input type="text" name="settings[contact_form_title]" class="form-control"
                                                            value="<?php echo e(\App\Models\Setting::get('contact_form_title', 'Get In Touch')); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label>Information Section Title</label>
                                                        <input type="text" name="settings[contact_info_title]" class="form-control"
                                                            value="<?php echo e(\App\Models\Setting::get('contact_info_title', 'Information')); ?>">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3">
                                                <label>Contact Form Subtitle</label>
                                                <textarea name="settings[contact_form_subtitle]" class="form-control" rows="2"><?php echo e(\App\Models\Setting::get('contact_form_subtitle', 'Use the form below to get in touch with the sales team')); ?></textarea>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                    name="settings[contact_section_enabled]" value="1"
                                                    <?php echo e(\App\Models\Setting::get('contact_section_enabled', '1') ? 'checked' : ''); ?>>
                                                <label class="form-check-label">
                                                    Enable Contact Section
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Contact Information -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">Contact Information</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label>Phone Number</label>
                                                        <input type="text" name="settings[contact_phone]" class="form-control"
                                                            value="<?php echo e(\App\Models\Setting::get('contact_phone', '+1 666 234 8888')); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label>Email Address</label>
                                                        <input type="email" name="settings[contact_email]" class="form-control"
                                                            value="<?php echo e(\App\Models\Setting::get('contact_email', 'themesflat@gmail.com')); ?>">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3">
                                                <label>Address</label>
                                                <textarea name="settings[contact_address]" class="form-control" rows="2"><?php echo e(\App\Models\Setting::get('contact_address', '2163 Phillips Gap Rd, West Jefferson, North Carolina, United States')); ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Operating Hours -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">Operating Hours</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label>Weekdays (Mon - Sat)</label>
                                                        <input type="text" name="settings[contact_weekdays_hours]" class="form-control"
                                                            value="<?php echo e(\App\Models\Setting::get('contact_weekdays_hours', '7:30am - 8:00pm PST')); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label>Sunday Hours</label>
                                                        <input type="text" name="settings[contact_sunday_hours]" class="form-control"
                                                            value="<?php echo e(\App\Models\Setting::get('contact_sunday_hours', '9:00am - 5:00pm PST')); ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- EmailJS Configuration -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">EmailJS Configuration</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="alert alert-info">
                                                <small>Configure your EmailJS settings for contact form functionality. Get these values from your EmailJS dashboard.</small>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label>Service ID</label>
                                                        <input type="text" name="settings[emailjs_service_id]" class="form-control"
                                                            value="<?php echo e(\App\Models\Setting::get('emailjs_service_id', 'service_noj8796')); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label>Template ID</label>
                                                        <input type="text" name="settings[emailjs_template_id]" class="form-control"
                                                            value="<?php echo e(\App\Models\Setting::get('emailjs_template_id', 'template_fs3xchn')); ?>">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group mb-3">
                                                <label>Public Key</label>
                                                <input type="text" name="settings[emailjs_public_key]" class="form-control"
                                                    value="<?php echo e(\App\Models\Setting::get('emailjs_public_key', 'iG4SCmR-YtJagQ4gV')); ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Success/Error Messages -->
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0">Form Messages</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label>Success Message</label>
                                                        <input type="text" name="settings[contact_success_message]" class="form-control"
                                                            value="<?php echo e(\App\Models\Setting::get('contact_success_message', 'You have successfully sent your message.')); ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group mb-3">
                                                        <label>Error Message</label>
                                                        <input type="text" name="settings[contact_error_message]" class="form-control"
                                                            value="<?php echo e(\App\Models\Setting::get('contact_error_message', 'Something went wrong')); ?>">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label>Submit Button Text</label>
                                                <input type="text" name="settings[contact_submit_text]" class="form-control"
                                                    value="<?php echo e(\App\Models\Setting::get('contact_submit_text', 'Send message')); ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Google Maps Section -->
                                    <div class="card">
                                        <div class="card-header">
                                            <h6 class="mb-0">Google Maps Integration</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="alert alert-info">
                                                <small>
                                                    <strong>How to get Google Maps embed URL:</strong><br>
                                                    1. Go to <a href="https://maps.google.com" target="_blank">Google Maps</a><br>
                                                    2. Search for your location<br>
                                                    3. Click "Share" button<br>
                                                    4. Click "Embed a map" tab<br>
                                                    5. Copy the src URL from the iframe code
                                                </small>
                                            </div>
                                            <div class="form-group mb-3">
                                                <label>Google Maps Embed URL</label>
                                                <textarea name="settings[contact_map_iframe_src]" class="form-control" rows="3" 
                                                    placeholder="https://www.google.com/maps/embed?pb=..."><?php echo e(\App\Models\Setting::get('contact_map_iframe_src', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3023.712380803123!2d-74.00594108459235!3d40.712775279328264!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a3168ef8b1f%3A0xe28a875ee38c8ed1!2sNew+York%2C+NY%2C+USA!5e0!3m2!1sen!2s!4v1617203294845!5m2!1sen!2s')); ?></textarea>
                                                <small class="form-text text-muted">Paste the full embed URL from Google Maps</small>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" 
                                                    name="settings[contact_map_enabled]" value="1"
                                                    <?php echo e(\App\Models\Setting::get('contact_map_enabled', '1') ? 'checked' : ''); ?>>
                                                <label class="form-check-label">
                                                    Enable Google Maps
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Terms of Use Tab -->
                                <div class="tab-pane fade" id="terms" role="tabpanel" aria-labelledby="terms-tab">
                                    <h5 class="mb-3">Terms of Use Sections</h5>

                                    <!-- Terms Section -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">1. Terms</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Content</label>
                                                <textarea name="settings[terms_section_1_content]"
                                                    class="form-control editor"
                                                    rows="5"><?php echo e(\App\Models\Setting::get('terms_section_1_content', '')); ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Limitations Section -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">2. Limitations</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Content</label>
                                                <textarea name="settings[terms_section_2_content]"
                                                    class="form-control editor"
                                                    rows="5"><?php echo e(\App\Models\Setting::get('terms_section_2_content', '')); ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Revisions and Errata Section -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">3. Revisions and Errata</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Content</label>
                                                <textarea name="settings[terms_section_3_content]"
                                                    class="form-control editor"
                                                    rows="5"><?php echo e(\App\Models\Setting::get('terms_section_3_content', '')); ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Site Terms Section -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">4. Site Terms of Use Modifications</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Content</label>
                                                <textarea name="settings[terms_section_4_content]"
                                                    class="form-control editor"
                                                    rows="5"><?php echo e(\App\Models\Setting::get('terms_section_4_content', '')); ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Risks Section -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="mb-0">5. Risks</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label>Content</label>
                                                <textarea name="settings[terms_section_5_content]"
                                                    class="form-control editor"
                                                    rows="5"><?php echo e(\App\Models\Setting::get('terms_section_5_content', '')); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mt-3">
                                <button type="submit" class="btn btn-primary">Save Settings</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
        <script>
            let testimonialIndex = <?php echo e(count(json_decode(\App\Models\Setting::get('testimonials_items', '[]'), true) ?: [])); ?>;
            let brandIndex = <?php echo e(count(json_decode(\App\Models\Setting::get('brands_items', '[]'), true) ?: [])); ?>;
            let teamIndex = <?php echo e(count(json_decode(\App\Models\Setting::get('team_items', '[]'), true) ?: [])); ?>;
            let featureIndex = <?php echo e(count(json_decode(\App\Models\Setting::get('features_items', '[]'), true) ?: [])); ?>;

            function addTestimonial() {
                const container = document.getElementById('testimonials-container');
                
                // Remove "no testimonials" message if exists
                const emptyMessage = container.querySelector('.text-muted');
                if (emptyMessage) {
                    emptyMessage.remove();
                }
                
                const template = `
                    <div class="testimonial-item border p-3 mb-3" data-index="${testimonialIndex}">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6>Testimonial #${testimonialIndex + 1}</h6>
                            <button type="button" class="btn btn-sm btn-danger" onclick="removeTestimonial(${testimonialIndex})">
                                Remove
                            </button>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Title</label>
                                    <input type="text" name="testimonials[${testimonialIndex}][title]" class="form-control" value="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Author</label>
                                    <input type="text" name="testimonials[${testimonialIndex}][author]" class="form-control" value="">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>Review Text</label>
                            <textarea name="testimonials[${testimonialIndex}][text]" class="form-control" rows="3"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label>Stars (1-5)</label>
                                    <select name="testimonials[${testimonialIndex}][stars]" class="form-control">
                                        <option value="1">1 Star</option>
                                        <option value="2">2 Stars</option>
                                        <option value="3">3 Stars</option>
                                        <option value="4">4 Stars</option>
                                        <option value="5" selected>5 Stars</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label>Order</label>
                                    <input type="number" name="testimonials[${testimonialIndex}][order]" class="form-control" value="${testimonialIndex + 1}" min="1">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" name="testimonials[${testimonialIndex}][enabled]" value="1" checked>
                                        <label class="form-check-label">Enabled</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <input type="hidden" name="testimonials[${testimonialIndex}][id]" value="${testimonialIndex + 1}">
                    </div>
                `;
                
                container.insertAdjacentHTML('beforeend', template);
                testimonialIndex++;
            }

            function removeTestimonial(index) {
                const item = document.querySelector(`[data-index="${index}"]`);
                if (item) {
                    item.remove();
                    
                    // Show empty message if no testimonials left
                    const container = document.getElementById('testimonials-container');
                    if (container.children.length === 0) {
                        container.innerHTML = '<p class="text-muted">No testimonials added yet. Click "Add Testimonial" to get started.</p>';
                    }
                }
            }

            function addBrand() {
                const container = document.getElementById('brands-container');
                
                // Remove "no brands" message if exists
                const emptyMessage = container.querySelector('.text-muted');
                if (emptyMessage) {
                    emptyMessage.remove();
                }
                
                const template = `
                    <div class="brand-item border p-3 mb-3" data-index="${brandIndex}">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6>Brand #${brandIndex + 1}</h6>
                            <button type="button" class="btn btn-sm btn-danger" onclick="removeBrand(${brandIndex})">
                                Remove
                            </button>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Brand Name</label>
                                    <input type="text" name="brands[${brandIndex}][name]" class="form-control" value="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Brand URL/Link</label>
                                    <input type="url" name="brands[${brandIndex}][url]" class="form-control" value="#" placeholder="https://example.com">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>Brand Image URL</label>
                            <input type="url" name="brands[${brandIndex}][image_url]" class="form-control" value="" placeholder="https://example.com/brand-logo.png">
                            <small class="form-text text-muted">Upload image to your server or use external URL</small>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group mb-3">
                                    <label>Image Width (px)</label>
                                    <input type="number" name="brands[${brandIndex}][width]" class="form-control" value="120" min="1">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-3">
                                    <label>Image Height (px)</label>
                                    <input type="number" name="brands[${brandIndex}][height]" class="form-control" value="60" min="1">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-3">
                                    <label>Order</label>
                                    <input type="number" name="brands[${brandIndex}][order]" class="form-control" value="${brandIndex + 1}" min="1">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" name="brands[${brandIndex}][enabled]" value="1" checked>
                                        <label class="form-check-label">Enabled</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <input type="hidden" name="brands[${brandIndex}][id]" value="${brandIndex + 1}">
                    </div>
                `;
                
                container.insertAdjacentHTML('beforeend', template);
                brandIndex++;
            }

            function removeBrand(index) {
                const item = document.querySelector(`.brand-item[data-index="${index}"]`);
                if (item) {
                    item.remove();
                    
                    // Show empty message if no brands left
                    const container = document.getElementById('brands-container');
                    if (container.children.length === 0) {
                        container.innerHTML = '<p class="text-muted">No brands added yet. Click "Add Brand" to get started.</p>';
                    }
                }
            }

            function addTeamMember() {
                const container = document.getElementById('team-container');
                
                // Remove "no team members" message if exists
                const emptyMessage = container.querySelector('.text-muted');
                if (emptyMessage) {
                    emptyMessage.remove();
                }
                
                const template = `
                    <div class="team-item border p-3 mb-3" data-index="${teamIndex}">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6>Team Member #${teamIndex + 1}</h6>
                            <button type="button" class="btn btn-sm btn-danger" onclick="removeTeamMember(${teamIndex})">
                                Remove
                            </button>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Full Name</label>
                                    <input type="text" name="team[${teamIndex}][name]" class="form-control" value="">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Position/Title</label>
                                    <input type="text" name="team[${teamIndex}][position]" class="form-control" value="">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>Photo URL</label>
                            <input type="url" name="team[${teamIndex}][image_url]" class="form-control" value="" placeholder="https://example.com/photo.jpg">
                            <small class="form-text text-muted">Upload team member photo or use external URL</small>
                        </div>
                        
                        <!-- Social Media Links -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">Social Media Links</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Facebook URL</label>
                                            <input type="url" name="team[${teamIndex}][facebook]" class="form-control" value="" placeholder="https://facebook.com/username">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Twitter URL</label>
                                            <input type="url" name="team[${teamIndex}][twitter]" class="form-control" value="" placeholder="https://twitter.com/username">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>Instagram URL</label>
                                            <input type="url" name="team[${teamIndex}][instagram]" class="form-control" value="" placeholder="https://instagram.com/username">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label>LinkedIn URL</label>
                                            <input type="url" name="team[${teamIndex}][linkedin]" class="form-control" value="" placeholder="https://linkedin.com/in/username">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Order</label>
                                    <input type="number" name="team[${teamIndex}][order]" class="form-control" value="${teamIndex + 1}" min="1">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" name="team[${teamIndex}][enabled]" value="1" checked>
                                        <label class="form-check-label">Enabled</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <input type="hidden" name="team[${teamIndex}][id]" value="${teamIndex + 1}">
                    </div>
                `;
                
                container.insertAdjacentHTML('beforeend', template);
                teamIndex++;
            }

            function removeTeamMember(index) {
                const item = document.querySelector(`.team-item[data-index="${index}"]`);
                if (item) {
                    item.remove();
                    
                    // Show empty message if no team members left
                    const container = document.getElementById('team-container');
                    if (container.children.length === 0) {
                        container.innerHTML = '<p class="text-muted">No team members added yet. Click "Add Team Member" to get started.</p>';
                    }
                }
            }

            function addFeature() {
                const container = document.getElementById('features-container');
                
                // Remove "no features" message if exists
                const emptyMessage = container.querySelector('.text-muted');
                if (emptyMessage) {
                    emptyMessage.remove();
                }
                
                const template = `
                    <div class="feature-item border p-3 mb-3" data-index="${featureIndex}">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6>Feature #${featureIndex + 1}</h6>
                            <button type="button" class="btn btn-sm btn-danger" onclick="removeFeature(${featureIndex})">
                                Remove
                            </button>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Feature Title</label>
                                    <input type="text" name="features[${featureIndex}][title]" class="form-control" value="" placeholder="Free Shipping">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Icon Class</label>
                                    <input type="text" name="features[${featureIndex}][icon]" class="form-control" value="" placeholder="icon-shipping">
                                    <small class="form-text text-muted">CSS icon class name (e.g., icon-shipping, icon-support)</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>Description</label>
                            <textarea name="features[${featureIndex}][description]" class="form-control" rows="3" placeholder="Free shipping on orders over $99"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label>Order</label>
                                    <input type="number" name="features[${featureIndex}][order]" class="form-control" value="${featureIndex + 1}" min="1">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" name="features[${featureIndex}][enabled]" value="1" checked>
                                        <label class="form-check-label">Enabled</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <input type="hidden" name="features[${featureIndex}][id]" value="${featureIndex + 1}">
                    </div>
                `;
                
                container.insertAdjacentHTML('beforeend', template);
                featureIndex++;
            }

            function removeFeature(index) {
                const item = document.querySelector(`.feature-item[data-index="${index}"]`);
                if (item) {
                    item.remove();
                    
                    // Show empty message if no features left
                    const container = document.getElementById('features-container');
                    if (container.children.length === 0) {
                        container.innerHTML = '<p class="text-muted">No features added yet. Click "Add Feature" to get started.</p>';
                    }
                }
            }


        </script>
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/admin/admin-arteefabrics/resources/views/admin/settings/index.blade.php ENDPATH**/ ?>