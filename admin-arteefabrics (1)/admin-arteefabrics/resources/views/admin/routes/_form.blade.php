{{-- resources/views/admin/routes/_form.blade.php --}}

{{-- Basic Information --}}
<div class="mb-4 pb-4 border-bottom">
    <h5 class="mb-3">Basic Information</h5>
    
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold">Route Name *</label>
            <input type="text" 
                   name="name" 
                   value="{{ old('name', $route->name ?? '') }}"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="e.g., blog, shop, products"
                   required>
            <div class="form-text">Internal identifier (lowercase, no spaces)</div>
            @error('name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Public URL *</label>
            <input type="text" 
                   name="public_url" 
                   value="{{ old('public_url', $route->public_url ?? '') }}"
                   class="form-control @error('public_url') is-invalid @enderror"
                   placeholder="/blogs"
                   required>
            <div class="form-text">URL users will see in browser</div>
            @error('public_url')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Component Path *</label>
            <input type="text" 
                   name="component_path" 
                   value="{{ old('component_path', $route->component_path ?? '') }}"
                   class="form-control @error('component_path') is-invalid @enderror"
                   placeholder="blog-list"
                   required>
            <div class="form-text">Next.js folder name (app/your-folder)</div>
            @error('component_path')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <label class="form-label fw-semibold">Route Type *</label>
            <select name="route_type" class="form-select @error('route_type') is-invalid @enderror" required>
                <option value="static" {{ old('route_type', $route->route_type ?? '') == 'static' ? 'selected' : '' }}>
                    Static Page
                </option>
                <option value="listing" {{ old('route_type', $route->route_type ?? '') == 'listing' ? 'selected' : '' }}>
                    Listing Page
                </option>
                <option value="dynamic" {{ old('route_type', $route->route_type ?? '') == 'dynamic' ? 'selected' : '' }}>
                    Dynamic Page
                </option>
            </select>
            @error('route_type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <label class="form-label fw-semibold">Display Order</label>
            <input type="number" 
                   name="display_order" 
                   value="{{ old('display_order', $route->display_order ?? 0) }}"
                   class="form-control">
            <div class="form-text">Lower numbers appear first</div>
        </div>
    </div>
</div>

{{-- SEO Settings --}}
<div class="mb-4 pb-4 border-bottom">
    <h5 class="mb-3">SEO Settings</h5>
    
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label fw-semibold">Meta Title</label>
            <input type="text" 
                   name="meta_title" 
                   value="{{ old('meta_title', $route->meta['title'] ?? '') }}"
                   class="form-control"
                   placeholder="Page Title - Artee Fabrics"
                   maxlength="60"
                   id="metaTitle">
            <div class="form-text">
                Recommended: 50-60 characters <span id="titleCount" class="ms-2"></span>
            </div>
        </div>

        <div class="col-12">
            <label class="form-label fw-semibold">Meta Description</label>
            <textarea name="meta_description"
                      rows="3"
                      class="form-control"
                      placeholder="Brief description of the page for search engines"
                      maxlength="160"
                      id="metaDescription">{{ old('meta_description', $route->meta['description'] ?? '') }}</textarea>
            <div class="form-text">
                Recommended: 150-160 characters <span id="descCount" class="ms-2"></span>
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Meta Keywords</label>
            <input type="text" 
                   name="meta_keywords" 
                   value="{{ old('meta_keywords', $route->meta['keywords'] ?? '') }}"
                   class="form-control"
                   placeholder="keyword1, keyword2, keyword3">
            <div class="form-text">Comma-separated keywords</div>
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Open Graph Image URL</label>
            <input type="url" 
                   name="og_image" 
                   value="{{ old('og_image', $route->meta['og_image'] ?? '') }}"
                   class="form-control"
                   placeholder="https://example.com/image.jpg">
            <div class="form-text">Image for social media (1200x630px)</div>
        </div>
    </div>
</div>

{{-- Sitemap Settings --}}
<div class="mb-4 pb-4 border-bottom">
    <h5 class="mb-3">Sitemap Settings</h5>
    
    <div class="row g-3">
        <div class="col-md-4">
            <div class="form-check form-switch">
                <input type="checkbox" 
                       name="include_in_sitemap" 
                       value="1"
                       {{ old('include_in_sitemap', $route->include_in_sitemap ?? true) ? 'checked' : '' }}
                       class="form-check-input"
                       id="includeSitemap">
                <label class="form-check-label fw-semibold" for="includeSitemap">
                    Include in Sitemap
                </label>
            </div>
            <div class="form-text">Add this route to sitemap.xml</div>
        </div>

        <div class="col-md-4">
            <label class="form-label fw-semibold">Priority (0.0 - 1.0)</label>
            <input type="number" 
                   name="sitemap_priority" 
                   value="{{ old('sitemap_priority', $route->sitemap_priority ?? 0.8) }}"
                   step="0.1"
                   min="0"
                   max="1"
                   class="form-control">
            <div class="form-text">Homepage: 1.0, Important: 0.8-0.9</div>
        </div>

        <div class="col-md-4">
            <label class="form-label fw-semibold">Change Frequency</label>
            <select name="sitemap_changefreq" class="form-select">
                <option value="always" {{ old('sitemap_changefreq', $route->sitemap_changefreq ?? 'weekly') == 'always' ? 'selected' : '' }}>Always</option>
                <option value="hourly" {{ old('sitemap_changefreq', $route->sitemap_changefreq ?? 'weekly') == 'hourly' ? 'selected' : '' }}>Hourly</option>
                <option value="daily" {{ old('sitemap_changefreq', $route->sitemap_changefreq ?? 'weekly') == 'daily' ? 'selected' : '' }}>Daily</option>
                <option value="weekly" {{ old('sitemap_changefreq', $route->sitemap_changefreq ?? 'weekly') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                <option value="monthly" {{ old('sitemap_changefreq', $route->sitemap_changefreq ?? 'weekly') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                <option value="yearly" {{ old('sitemap_changefreq', $route->sitemap_changefreq ?? 'weekly') == 'yearly' ? 'selected' : '' }}>Yearly</option>
                <option value="never" {{ old('sitemap_changefreq', $route->sitemap_changefreq ?? 'weekly') == 'never' ? 'selected' : '' }}>Never</option>
            </select>
        </div>
    </div>
</div>

{{-- Status --}}
<div class="mb-4">
    <div class="form-check form-switch">
        <input type="checkbox" 
               name="is_active" 
               value="1"
               {{ old('is_active', $route->is_active ?? true) ? 'checked' : '' }}
               class="form-check-input"
               id="isActive">
        <label class="form-check-label fw-semibold" for="isActive">
            Active (Route is live and accessible)
        </label>
    </div>
</div>

{{-- Actions --}}
<div class="d-flex gap-2 pt-3 border-top">
    <button type="submit" class="btn btn-primary px-4">
        <i class="bi bi-check-circle me-1"></i>
        {{ isset($route) ? 'Update Route' : 'Create Route' }}
    </button>
    <a href="{{ route('admin.routes.index') }}" class="btn btn-secondary px-4">
        <i class="bi bi-x-circle me-1"></i> Cancel
    </a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Meta Title Counter
    const metaTitle = document.getElementById('metaTitle');
    const titleCount = document.getElementById('titleCount');
    
    if (metaTitle && titleCount) {
        function updateTitleCount() {
            const length = metaTitle.value.length;
            titleCount.textContent = `(${length}/60)`;
            titleCount.className = length > 60 ? 'ms-2 text-danger' : 'ms-2 text-muted';
        }
        updateTitleCount();
        metaTitle.addEventListener('input', updateTitleCount);
    }
    
    // Meta Description Counter
    const metaDesc = document.getElementById('metaDescription');
    const descCount = document.getElementById('descCount');
    
    if (metaDesc && descCount) {
        function updateDescCount() {
            const length = metaDesc.value.length;
            descCount.textContent = `(${length}/160)`;
            descCount.className = length > 160 ? 'ms-2 text-danger' : 'ms-2 text-muted';
        }
        updateDescCount();
        metaDesc.addEventListener('input', updateDescCount);
    }
});
</script>