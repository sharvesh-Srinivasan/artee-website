@extends('layouts.app')

@section('content')
<div class="nav-builder-container container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Header Navigation Builder</h4>
        <button type="button" class="btn btn-primary" id="navBuilderSaveBtn">
            <i class="fas fa-save"></i> Save Navigation
        </button>
    </div>

    <div class="row g-3">
        <!-- Left Panel - Available Items -->
        <div class="col-lg-4">
            <!-- Custom Links -->
            <div class="nav-builder-card card mb-3 shadow-sm">
                <div class="nav-builder-card-header card-header">
                    <h6 class="mb-0">Custom Links</h6>
                </div>
                <div class="nav-builder-card-body card-body">
                    <input type="text" class="form-control form-control-sm mb-2" id="navBuilderCustomLinkTitle" placeholder="Link Title">
                    <input type="text" class="form-control form-control-sm mb-2" id="navBuilderCustomLinkUrl" placeholder="URL (e.g., /about-us)">
                    <button type="button" class="btn btn-sm btn-success w-100" id="navBuilderAddCustomLink">
                        <i class="fas fa-plus"></i> Add Custom Link
                    </button>
                </div>
            </div>

            <!-- Products -->
            <div class="nav-builder-card card mb-3 shadow-sm">
                <div class="nav-builder-card-header card-header">
                    <h6 class="mb-0">Products</h6>
                </div>
                <div class="nav-builder-card-body card-body p-0">
                    <div class="p-3 pb-2">
                        <input type="text" class="form-control form-control-sm" id="navBuilderSearchProducts" placeholder="Search products...">
                    </div>
                    <div id="navBuilderProductsList" class="nav-builder-items-list" style="max-height: 300px; overflow-y: auto;">
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-search mb-2"></i>
                            <p class="mb-0"><small>Search to load products...</small></p>
                        </div>
                    </div>
                    <div id="navBuilderProductsLoader" class="text-center py-2 border-top d-none">
                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Categories -->
            <div class="nav-builder-card card mb-3 shadow-sm">
                <div class="nav-builder-card-header card-header">
                    <h6 class="mb-0">Categories</h6>
                </div>
                <div class="nav-builder-card-body card-body p-0">
                    <div class="p-3 pb-2">
                        <input type="text" class="form-control form-control-sm" id="navBuilderSearchCategories" placeholder="Search categories...">
                    </div>
                    <div id="navBuilderCategoriesList" class="nav-builder-items-list" style="max-height: 300px; overflow-y: auto;">
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-search mb-2"></i>
                            <p class="mb-0"><small>Search to load categories...</small></p>
                        </div>
                    </div>
                    <div id="navBuilderCategoriesLoader" class="text-center py-2 border-top d-none">
                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel - Navigation Structure -->
        <div class="col-lg-8">
            <div class="nav-builder-card card shadow-sm">
                <div class="nav-builder-card-header card-header">
                    <h6 class="mb-0">
                        Navigation Structure 
                        <span class="badge bg-info ms-2">Max 10 Parent Items</span>
                        <span class="badge bg-warning ms-1">Each Parent: Max 4 Children</span>
                        <span class="badge bg-success ms-1">Each Child: Max 5 Sub-Children</span>
                    </h6>
                </div>
                <div class="nav-builder-card-body card-body" style="min-height: 400px;">
                    <div id="navBuilderContainer" class="nav-builder-wrapper">
                        <ul class="nav-builder-items-sortable" id="navBuilderMainNav">
                            @if($items->count() > 0)
                                @foreach($items as $item)
                                    <li class="nav-builder-item" 
                                        data-level="0"
                                        data-type="{{ $item->type }}" 
                                        data-ref-id="{{ $item->reference_id ?? '' }}" 
                                        data-title="{{ $item->title }}"
                                        data-slug="{{ $item->slug ?? '' }}"
                                        data-url="{{ $item->url ?? '' }}"
                                        data-media-id="{{ $item->media_id ?? '' }}"
                                        data-image="{{ $item->image ?? '' }}">
                                        <div class="nav-builder-item-header">
                                            <div class="nav-builder-item-title">
                                                @if($item->image_url)
                                                    <img src="{{ $item->image_url }}" class="nav-builder-item-image" alt="">
                                                @endif
                                                <span>{{ $item->title }}</span>
                                                <span class="badge {{ $item->type === 'product' ? 'bg-primary' : ($item->type === 'category' ? 'bg-success' : 'bg-secondary') }} nav-builder-item-badge">
                                                    {{ $item->type }}
                                                </span>
                                            </div>
                                            <div class="nav-builder-item-actions">
                                                <button type="button" class="btn btn-sm btn-outline-primary nav-builder-add-child-btn" title="Add Child Item (Max 4)">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-info nav-builder-add-image-btn" title="Add/Change Image">
                                                    <i class="fas fa-image"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger nav-builder-remove-item-btn" title="Remove Item">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <ul class="nav-builder-item-children">
                                            @if($item->children && $item->children->count() > 0)
                                                @foreach($item->children as $child)
                                                    @include('admin.navigation.partials.nav-item', ['item' => $child, 'level' => 1])
                                                @endforeach
                                            @endif
                                        </ul>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        @if($items->count() == 0)
                            <div class="nav-builder-empty-state text-center py-5">
                                <i class="fas fa-bars fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted">No navigation items yet</h5>
                                <p class="text-muted">Drag items from the left panel to build your navigation</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Media Library Modal -->
@include('components.media-library-modal')

<!-- Add Child Modal -->
<div class="modal fade" id="navBuilderAddChildModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Child Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Type Selection -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Select Child Type</label>
                    <div class="btn-group w-100" role="group">
                        <input type="radio" class="btn-check" name="childType" id="childTypeCustom" value="custom" checked>
                        <label class="btn btn-outline-secondary" for="childTypeCustom">
                            <i class="fas fa-link me-2"></i>Custom Link
                        </label>

                        <input type="radio" class="btn-check" name="childType" id="childTypeProduct" value="product">
                        <label class="btn btn-outline-primary" for="childTypeProduct">
                            <i class="fas fa-box me-2"></i>Product
                        </label>

                        <input type="radio" class="btn-check" name="childType" id="childTypeCategory" value="category">
                        <label class="btn btn-outline-success" for="childTypeCategory">
                            <i class="fas fa-folder me-2"></i>Category
                        </label>
                    </div>
                </div>

                <!-- Custom Link Form -->
                <div id="childCustomForm" class="child-type-form">
                    <div class="mb-3">
                        <label class="form-label">Link Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="childCustomTitle" placeholder="Enter link title">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="childCustomUrl" placeholder="e.g., /about-us">
                    </div>
                </div>

                <!-- Product Selection Form -->
                <div id="childProductForm" class="child-type-form" style="display: none;">
                    <div class="mb-3">
                        <label class="form-label">Search Product</label>
                        <input type="text" class="form-control" id="childProductSearch" placeholder="Type to search products...">
                    </div>
                    <div id="childProductResults" class="search-results-container" style="max-height: 300px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 4px;">
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-search mb-2"></i>
                            <p class="mb-0"><small>Start typing to search products</small></p>
                        </div>
                    </div>
                    <input type="hidden" id="selectedProductId">
                    <input type="hidden" id="selectedProductTitle">
                    <input type="hidden" id="selectedProductSlug">
                </div>

                <!-- Category Selection Form -->
                <div id="childCategoryForm" class="child-type-form" style="display: none;">
                    <div class="mb-3">
                        <label class="form-label">Search Category</label>
                        <input type="text" class="form-control" id="childCategorySearch" placeholder="Type to search categories...">
                    </div>
                    <div id="childCategoryResults" class="search-results-container" style="max-height: 300px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 4px;">
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-search mb-2"></i>
                            <p class="mb-0"><small>Start typing to search categories</small></p>
                        </div>
                    </div>
                    <input type="hidden" id="selectedCategoryId">
                    <input type="hidden" id="selectedCategoryTitle">
                    <input type="hidden" id="selectedCategorySlug">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="navBuilderConfirmAddChild">
                    <i class="fas fa-plus me-2"></i>Add Child
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Navigation Builder Specific Styles */
.nav-builder-items-sortable {
    list-style: none;
    padding: 0;
    margin: 0;
    min-height: 50px;
}

.nav-builder-item {
    background: #ffffff;
    border: 1px solid #e0e0e0;
    border-radius: 6px;
    padding: 12px;
    margin-bottom: 8px;
    cursor: move;
    transition: all 0.2s ease;
}

/* Level-based styling */
.nav-builder-item[data-level="0"] {
    border-left: 4px solid #0d6efd;
}

.nav-builder-item[data-level="1"] {
    border-left: 4px solid #ffc107;
    background: #fffbf0;
}

.nav-builder-item[data-level="2"] {
    border-left: 4px solid #198754;
    background: #f0f9f4;
}

.nav-builder-item:hover {
    border-color: #0d6efd;
    box-shadow: 0 2px 8px rgba(13, 110, 253, 0.1);
}

.nav-builder-item.dragging {
    opacity: 0.4;
    background: #f8f9fa;
}

.nav-builder-item-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.nav-builder-item-title {
    flex: 1;
    font-weight: 500;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
    word-break: break-word;
}

.nav-builder-item-actions {
    display: flex;
    gap: 5px;
    flex-shrink: 0;
}

.nav-builder-item-actions .btn {
    padding: 4px 8px;
    line-height: 1;
}

.nav-builder-item-children {
    list-style: none;
    padding-left: 30px;
    margin-top: 10px;
    margin-bottom: 0;
}

.nav-builder-item-children:empty {
    display: none;
}

.nav-builder-item-badge {
    font-size: 0.65rem;
    padding: 3px 8px;
    font-weight: 600;
}

.nav-builder-item-image {
    width: 32px;
    height: 32px;
    object-fit: cover;
    border-radius: 4px;
    border: 1px solid #dee2e6;
}

/* Items List */
.nav-builder-items-list .nav-builder-list-item {
    padding: 12px;
    border-bottom: 1px solid #f0f0f0;
    cursor: pointer;
    transition: all 0.2s ease;
}

.nav-builder-items-list .nav-builder-list-item:last-child {
    border-bottom: none;
}

.nav-builder-items-list .nav-builder-list-item:hover {
    background: #f8f9fa;
    padding-left: 16px;
}

.nav-builder-items-list .nav-builder-list-item:active {
    background: #e9ecef;
}

.nav-builder-empty-state {
    border: 2px dashed #dee2e6;
    border-radius: 8px;
    background: #f8f9fa;
}

/* Card Styling */
.nav-builder-card {
    border: 1px solid #e0e0e0;
}

.nav-builder-card-header {
    background: #f8f9fa;
    border-bottom: 1px solid #e0e0e0;
    padding: 12px 16px;
}

.nav-builder-card-header h6 {
    color: #495057;
    font-weight: 600;
}

/* Modal Search Results */
.search-results-item {
    padding: 12px;
    border-bottom: 1px solid #f0f0f0;
    cursor: pointer;
    transition: all 0.2s ease;
}

.search-results-item:hover {
    background: #f8f9fa;
}

.search-results-item.selected {
    background: #e7f3ff;
    border-left: 3px solid #0d6efd;
}

.search-results-item:last-child {
    border-bottom: none;
}

/* Responsive */
@media (max-width: 991px) {
    .nav-builder-container .col-lg-4, 
    .nav-builder-container .col-lg-8 {
        margin-bottom: 1rem;
    }
}

/* Scrollbar Styling */
.nav-builder-items-list::-webkit-scrollbar,
.search-results-container::-webkit-scrollbar {
    width: 6px;
}

.nav-builder-items-list::-webkit-scrollbar-track,
.search-results-container::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.nav-builder-items-list::-webkit-scrollbar-thumb,
.search-results-container::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.nav-builder-items-list::-webkit-scrollbar-thumb:hover,
.search-results-container::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
let navBuilderProductsPage = 1;
let navBuilderCategoriesPage = 1;
let navBuilderProductsSearchTimeout;
let navBuilderCategoriesSearchTimeout;
let navBuilderCurrentImageTarget = null;
let navBuilderProductsHasMore = true;
let navBuilderCategoriesHasMore = true;
let navBuilderCurrentParentForChild = null;

// Child search timeouts
let childProductSearchTimeout;
let childCategorySearchTimeout;

// Navigation limits
const NAV_LIMITS = {
    MAX_PARENT_ITEMS: 10,
    MAX_LEVEL_1_CHILDREN: 4,
    MAX_LEVEL_2_CHILDREN: 5
};

$(document).ready(function() {
    navBuilderInitSortable();
    
    // Media Library Selection Handler
    document.addEventListener('mediaSelected', function(event) {
        const detail = event.detail;
        
        if (navBuilderCurrentImageTarget) {
            navBuilderCurrentImageTarget.find('.nav-builder-item-image').remove();
            navBuilderCurrentImageTarget.attr('data-media-id', detail.id);
            navBuilderCurrentImageTarget.attr('data-image', '');
            navBuilderCurrentImageTarget.find('.nav-builder-item-title').prepend(
                `<img src="${detail.url}" class="nav-builder-item-image" alt="">`
            );
            navBuilderCurrentImageTarget = null;
        }
    });
    
    // Type Selection in Modal
    $('input[name="childType"]').change(function() {
        $('.child-type-form').hide();
        const selectedType = $(this).val();
        $(`#child${selectedType.charAt(0).toUpperCase() + selectedType.slice(1)}Form`).show();
    });

    // Child Product Search
    $('#childProductSearch').on('input', function() {
        clearTimeout(childProductSearchTimeout);
        const search = $(this).val().trim();
        
        if (search.length < 2) {
            $('#childProductResults').html(`
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-search mb-2"></i>
                    <p class="mb-0"><small>Type at least 2 characters</small></p>
                </div>
            `);
            return;
        }
        
        childProductSearchTimeout = setTimeout(() => {
            searchChildProducts(search);
        }, 500);
    });

    // Child Category Search
    $('#childCategorySearch').on('input', function() {
        clearTimeout(childCategorySearchTimeout);
        const search = $(this).val().trim();
        
        if (search.length < 2) {
            $('#childCategoryResults').html(`
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-search mb-2"></i>
                    <p class="mb-0"><small>Type at least 2 characters</small></p>
                </div>
            `);
            return;
        }
        
        childCategorySearchTimeout = setTimeout(() => {
            searchChildCategories(search);
        }, 500);
    });

    // Confirm Add Child
    $('#navBuilderConfirmAddChild').click(function() {
        const childType = $('input[name="childType"]:checked').val();
        let childData = null;

        if (childType === 'custom') {
            const title = $('#childCustomTitle').val().trim();
            const url = $('#childCustomUrl').val().trim();
            
            if (!title || !url) {
                alert('Please fill all required fields');
                return;
            }
            
            childData = {
                type: 'custom',
                title: title,
                url: url,
                slug: null,
                reference_id: null,
                media_id: null,
                image: null
            };
        } else if (childType === 'product') {
            const productId = $('#selectedProductId').val();
            const productTitle = $('#selectedProductTitle').val();
            const productSlug = $('#selectedProductSlug').val();
            
            if (!productId) {
                alert('Please select a product');
                return;
            }
            
            childData = {
                type: 'product',
                title: productTitle,
                url: null,
                slug: productSlug,
                reference_id: productId,
                media_id: null,
                image: null
            };
        } else if (childType === 'category') {
            const categoryId = $('#selectedCategoryId').val();
            const categoryTitle = $('#selectedCategoryTitle').val();
            const categorySlug = $('#selectedCategorySlug').val();
            
            if (!categoryId) {
                alert('Please select a category');
                return;
            }
            
            childData = {
                type: 'category',
                title: categoryTitle,
                url: null,
                slug: categorySlug,
                reference_id: categoryId,
                media_id: null,
                image: null
            };
        }

        if (childData && navBuilderCurrentParentForChild) {
            navBuilderAddNavItem(childData, navBuilderCurrentParentForChild);
            $('#navBuilderAddChildModal').modal('hide');
            resetChildModal();
        }
    });

    // Reset modal on hide
    $('#navBuilderAddChildModal').on('hidden.bs.modal', function() {
        resetChildModal();
    });
    
    // Search Products with debounce
    $('#navBuilderSearchProducts').on('input', function() {
        clearTimeout(navBuilderProductsSearchTimeout);
        const searchVal = $(this).val().trim();
        
        if (searchVal.length === 0) {
            $('#navBuilderProductsList').html(`
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-search mb-2"></i>
                    <p class="mb-0"><small>Search to load products...</small></p>
                </div>
            `);
            return;
        }
        
        navBuilderProductsSearchTimeout = setTimeout(() => {
            navBuilderProductsPage = 1;
            navBuilderProductsHasMore = true;
            navBuilderSearchProducts(searchVal);
        }, 500);
    });

    // Search Categories with debounce
    $('#navBuilderSearchCategories').on('input', function() {
        clearTimeout(navBuilderCategoriesSearchTimeout);
        const searchVal = $(this).val().trim();
        
        if (searchVal.length === 0) {
            $('#navBuilderCategoriesList').html(`
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-search mb-2"></i>
                    <p class="mb-0"><small>Search to load categories...</small></p>
                </div>
            `);
            return;
        }
        
        navBuilderCategoriesSearchTimeout = setTimeout(() => {
            navBuilderCategoriesPage = 1;
            navBuilderCategoriesHasMore = true;
            navBuilderSearchCategories(searchVal);
        }, 500);
    });

    // Infinite scroll for products
    $('#navBuilderProductsList').on('scroll', function() {
        if (!navBuilderProductsHasMore) return;
        
        if($(this).scrollTop() + $(this).innerHeight() >= $(this)[0].scrollHeight - 50) {
            const search = $('#navBuilderSearchProducts').val().trim();
            if (search) {
                navBuilderProductsPage++;
                navBuilderSearchProducts(search, true);
            }
        }
    });

    // Infinite scroll for categories
    $('#navBuilderCategoriesList').on('scroll', function() {
        if (!navBuilderCategoriesHasMore) return;
        
        if($(this).scrollTop() + $(this).innerHeight() >= $(this)[0].scrollHeight - 50) {
            const search = $('#navBuilderSearchCategories').val().trim();
            if (search) {
                navBuilderCategoriesPage++;
                navBuilderSearchCategories(search, true);
            }
        }
    });

    // Add Custom Link
    $('#navBuilderAddCustomLink').click(function() {
        const title = $('#navBuilderCustomLinkTitle').val().trim();
        const url = $('#navBuilderCustomLinkUrl').val().trim();
        
        if (!title) {
            alert('Please enter link title');
            $('#navBuilderCustomLinkTitle').focus();
            return;
        }
        
        if (!url) {
            alert('Please enter URL');
            $('#navBuilderCustomLinkUrl').focus();
            return;
        }

        if ($('#navBuilderMainNav > .nav-builder-item').length >= NAV_LIMITS.MAX_PARENT_ITEMS) {
            alert(`Maximum ${NAV_LIMITS.MAX_PARENT_ITEMS} parent items allowed!`);
            return;
        }

        navBuilderAddNavItem({
            type: 'custom',
            title: title,
            url: url,
            slug: null,
            reference_id: null,
            media_id: null,
            image: null
        });

        $('#navBuilderCustomLinkTitle').val('');
        $('#navBuilderCustomLinkUrl').val('');
        
        const btn = $(this);
        btn.html('<i class="fas fa-check"></i> Added!').prop('disabled', true);
        setTimeout(() => {
            btn.html('<i class="fas fa-plus"></i> Add Custom Link').prop('disabled', false);
        }, 1000);
    });

    // Save Navigation
    $('#navBuilderSaveBtn').click(function() {
        const items = navBuilderGetNavigationStructure();
        
        if (items.length === 0) {
            alert('Please add at least one navigation item');
            return;
        }
        
        const btn = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...');
        
        $.ajax({
            url: '{{ route("admin.navigation.save") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                items: items
            },
            success: function(response) {
                btn.html('<i class="fas fa-check"></i> Saved!').removeClass('btn-primary').addClass('btn-success');
                
                setTimeout(() => {
                    location.reload();
                }, 1000);
            },
            error: function(xhr) {
                alert('Error saving navigation. Please try again.');
                btn.prop('disabled', false).html('<i class="fas fa-save"></i> Save Navigation');
            }
        });
    });
});

function searchChildProducts(search) {
    $('#childProductResults').html('<div class="text-center py-3"><div class="spinner-border spinner-border-sm"></div></div>');
    
    $.ajax({
        url: '{{ route("admin.navigation.search.products") }}',
        data: { search: search, page: 1 },
        success: function(response) {
            if (response.data.length === 0) {
                $('#childProductResults').html(`
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-inbox mb-2"></i>
                        <p class="mb-0"><small>No products found</small></p>
                    </div>
                `);
            } else {
                let html = '';
                response.data.forEach(product => {
                    html += `
                        <div class="search-results-item" data-id="${product.id}" data-title="${product.title}" data-slug="${product.slug}">
                            <div class="fw-semibold">${product.title}</div>
                            <small class="text-muted">/${product.slug}</small>
                        </div>
                    `;
                });
                $('#childProductResults').html(html);
            }
        }
    });
}

function searchChildCategories(search) {
    $('#childCategoryResults').html('<div class="text-center py-3"><div class="spinner-border spinner-border-sm"></div></div>');
    
    $.ajax({
        url: '{{ route("admin.navigation.search.categories") }}',
        data: { search: search, page: 1 },
        success: function(response) {
            if (response.data.length === 0) {
                $('#childCategoryResults').html(`
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-inbox mb-2"></i>
                        <p class="mb-0"><small>No categories found</small></p>
                    </div>
                `);
            } else {
                let html = '';
                response.data.forEach(category => {
                    html += `
                        <div class="search-results-item" data-id="${category.id}" data-title="${category.name}" data-slug="${category.slug}">
                            <div class="fw-semibold">${category.name}</div>
                            <small class="text-muted">/${category.slug}</small>
                        </div>
                    `;
                });
                $('#childCategoryResults').html(html);
            }
        }
    });
}

// Product selection handler
$(document).on('click', '#childProductResults .search-results-item', function() {
    $('#childProductResults .search-results-item').removeClass('selected');
    $(this).addClass('selected');
    
    $('#selectedProductId').val($(this).data('id'));
    $('#selectedProductTitle').val($(this).data('title'));
    $('#selectedProductSlug').val($(this).data('slug'));
});

// Category selection handler
$(document).on('click', '#childCategoryResults .search-results-item', function() {
    $('#childCategoryResults .search-results-item').removeClass('selected');
    $(this).addClass('selected');
    
    $('#selectedCategoryId').val($(this).data('id'));
    $('#selectedCategoryTitle').val($(this).data('title'));
    $('#selectedCategorySlug').val($(this).data('slug'));
});

function resetChildModal() {
    $('#childTypeCustom').prop('checked', true).trigger('change');
    $('#childCustomTitle, #childCustomUrl').val('');
    $('#childProductSearch, #childCategorySearch').val('');
    $('#selectedProductId, #selectedProductTitle, #selectedProductSlug').val('');
    $('#selectedCategoryId, #selectedCategoryTitle, #selectedCategorySlug').val('');
    $('#childProductResults, #childCategoryResults').html(`
        <div class="text-center py-4 text-muted">
            <i class="fas fa-search mb-2"></i>
            <p class="mb-0"><small>Start typing to search</small></p>
        </div>
    `);
}

function navBuilderSearchProducts(search, append = false) {
    if (!append) {
        $('#navBuilderProductsList').html('');
    }

    $('#navBuilderProductsLoader').removeClass('d-none');

    $.ajax({
        url: '{{ route("admin.navigation.search.products") }}',
        data: { search: search, page: navBuilderProductsPage },
        success: function(response) {
            if (response.data.length === 0) {
                if (!append) {
                    $('#navBuilderProductsList').html(`
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-inbox mb-2"></i>
                            <p class="mb-0"><small>No products found</small></p>
                        </div>
                    `);
                }
                navBuilderProductsHasMore = false;
            } else {
                response.data.forEach(product => {
                    $('#navBuilderProductsList').append(`
                        <div class="nav-builder-list-item" data-type="product" data-id="${product.id}" data-title="${product.title}" data-slug="${product.slug}">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="fw-semibold">${product.title}</div>
                                    <small class="text-muted">/${product.slug}</small>
                                </div>
                                <i class="fas fa-plus text-primary"></i>
                            </div>
                        </div>
                    `);
                });
                
                if (response.data.length < 20) {
                    navBuilderProductsHasMore = false;
                }
            }
            
            $('#navBuilderProductsLoader').addClass('d-none');
        },
        error: function() {
            $('#navBuilderProductsLoader').addClass('d-none');
            if (!append) {
                $('#navBuilderProductsList').html(`
                    <div class="text-center py-4 text-danger">
                        <i class="fas fa-exclamation-triangle mb-2"></i>
                        <p class="mb-0"><small>Error loading products</small></p>
                    </div>
                `);
            }
        }
    });
}

function navBuilderSearchCategories(search, append = false) {
    if (!append) {
        $('#navBuilderCategoriesList').html('');
    }

    $('#navBuilderCategoriesLoader').removeClass('d-none');

    $.ajax({
        url: '{{ route("admin.navigation.search.categories") }}',
        data: { search: search, page: navBuilderCategoriesPage },
        success: function(response) {
            if (response.data.length === 0) {
                if (!append) {
                    $('#navBuilderCategoriesList').html(`
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-inbox mb-2"></i>
                            <p class="mb-0"><small>No categories found</small></p>
                        </div>
                    `);
                }
                navBuilderCategoriesHasMore = false;
            } else {
                response.data.forEach(category => {
                    $('#navBuilderCategoriesList').append(`
                        <div class="nav-builder-list-item" data-type="category" data-id="${category.id}" data-title="${category.name}" data-slug="${category.slug}">
                            <div class="d-flex align-items-start">
                                <div class="flex-grow-1">
                                    <div class="fw-semibold">${category.name}</div>
                                    <small class="text-muted">/${category.slug}</small>
                                </div>
                                <i class="fas fa-plus text-success"></i>
                            </div>
                        </div>
                    `);
                });
                
                if (response.data.length < 20) {
                    navBuilderCategoriesHasMore = false;
                }
            }
            
            $('#navBuilderCategoriesLoader').addClass('d-none');
        },
        error: function() {
            $('#navBuilderCategoriesLoader').addClass('d-none');
            if (!append) {
                $('#navBuilderCategoriesList').html(`
                    <div class="text-center py-4 text-danger">
                        <i class="fas fa-exclamation-triangle mb-2"></i>
                        <p class="mb-0"><small>Error loading categories</small></p>
                    </div>
                `);
            }
        }
    });
}

// Click to add item
$(document).on('click', '.nav-builder-list-item', function() {
    if ($('#navBuilderMainNav > .nav-builder-item').length >= NAV_LIMITS.MAX_PARENT_ITEMS) {
        alert(`Maximum ${NAV_LIMITS.MAX_PARENT_ITEMS} parent items allowed!`);
        return;
    }

    const item = {
        type: $(this).data('type'),
        title: $(this).data('title'),
        slug: $(this).data('slug'),
        reference_id: $(this).data('id'),
        url: null,
        media_id: null,
        image: null
    };

    $(this).css('background', '#d1e7dd');
    setTimeout(() => {
        $(this).css('background', '');
    }, 300);

    navBuilderAddNavItem(item);
});

function navBuilderAddNavItem(item, parentEl = null) {
    const targetList = parentEl ? parentEl.find('> .nav-builder-item-children') : $('#navBuilderMainNav');
    
    // Check parent level and apply limits
    if (parentEl) {
        const parentLevel = parseInt(parentEl.attr('data-level'));
        const currentChildrenCount = parentEl.find('> .nav-builder-item-children > .nav-builder-item').length;
        
        // Level 0 parent ke andar max 4 children
        if (parentLevel === 0 && currentChildrenCount >= NAV_LIMITS.MAX_LEVEL_1_CHILDREN) {
            alert(`Maximum ${NAV_LIMITS.MAX_LEVEL_1_CHILDREN} children allowed for this parent item!`);
            return;
        }
        
        // Level 1 parent ke andar max 5 children
        if (parentLevel === 1 && currentChildrenCount >= NAV_LIMITS.MAX_LEVEL_2_CHILDREN) {
            alert(`Maximum ${NAV_LIMITS.MAX_LEVEL_2_CHILDREN} sub-children allowed for this item!`);
            return;
        }
        
        // Level 2 ke andar children allow nahi
        if (parentLevel >= 2) {
            alert('Maximum nesting level reached! Cannot add more children.');
            return;
        }
    }
    
    // Check if already exists (only for products and categories)
    if (item.type !== 'custom') {
        const exists = targetList.find(`[data-type="${item.type}"][data-ref-id="${item.reference_id}"]`).length > 0;
        if (exists) {
            alert(`This ${item.type} is already in navigation`);
            return;
        }
    }

    // Determine level
    const level = parentEl ? parseInt(parentEl.attr('data-level')) + 1 : 0;
    const itemHtml = navBuilderCreateNavItemHtml(item, level);
    targetList.append(itemHtml);
    
    $('.nav-builder-empty-state').remove();
    navBuilderInitSortable();
}

function navBuilderCreateNavItemHtml(item, level = 0) {
    const badgeClass = item.type === 'product' ? 'bg-primary' : item.type === 'category' ? 'bg-success' : 'bg-secondary';
    const imageHtml = item.image || item.media_id ? `<img src="${item.image || ''}" class="nav-builder-item-image" alt="">` : '';
    
    // Button visibility based on level
    let childButtons = '';
    
    if (level === 0) {
        // Level 0: Add Child + Add Image + Remove
        childButtons = `
            <button type="button" class="btn btn-sm btn-outline-primary nav-builder-add-child-btn" 
                    title="Add Child Item (Max ${NAV_LIMITS.MAX_LEVEL_1_CHILDREN})">
                <i class="fas fa-plus"></i>
            </button>
            <button type="button" class="btn btn-sm btn-outline-info nav-builder-add-image-btn" title="Add/Change Image">
                <i class="fas fa-image"></i>
            </button>
        `;
    } else if (level === 1) {
        // Level 1: Add Child + Remove (NO IMAGE BUTTON)
        childButtons = `
            <button type="button" class="btn btn-sm btn-outline-primary nav-builder-add-child-btn" 
                    title="Add Child Item (Max ${NAV_LIMITS.MAX_LEVEL_2_CHILDREN})">
                <i class="fas fa-plus"></i>
            </button>
        `;
    }
    // Level 2: Only Remove button (no other buttons)
    
    return `
        <li class="nav-builder-item" 
            data-level="${level}"
            data-type="${item.type}" 
            data-ref-id="${item.reference_id || ''}" 
            data-title="${item.title}"
            data-slug="${item.slug || ''}"
            data-url="${item.url || ''}"
            data-media-id="${item.media_id || ''}"
            data-image="${item.image || ''}">
            <div class="nav-builder-item-header">
                <div class="nav-builder-item-title">
                    ${imageHtml}
                    <span>${item.title}</span>
                    <span class="badge ${badgeClass} nav-builder-item-badge">${item.type}</span>
                    <span class="badge bg-light text-dark" style="font-size: 0.6rem;">Level ${level}</span>
                </div>
                <div class="nav-builder-item-actions">
                    ${childButtons}
                    <button type="button" class="btn btn-sm btn-outline-danger nav-builder-remove-item-btn" title="Remove Item">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <ul class="nav-builder-item-children"></ul>
        </li>
    `;
}

// Add Child Item - Open Modal
$(document).on('click', '.nav-builder-add-child-btn', function(e) {
    e.stopPropagation();
    navBuilderCurrentParentForChild = $(this).closest('.nav-builder-item');
    $('#navBuilderAddChildModal').modal('show');
});

// Add/Change Image - Open Media Library (ONLY FOR LEVEL 0)
$(document).on('click', '.nav-builder-add-image-btn', function(e) {
    e.stopPropagation();
    navBuilderCurrentImageTarget = $(this).closest('.nav-builder-item');
    $('#mediaLibraryModal').modal('show');
});

// Remove Item
$(document).on('click', '.nav-builder-remove-item-btn', function(e) {
    e.stopPropagation();
    
    if (confirm('Are you sure you want to remove this item and its children?')) {
        $(this).closest('.nav-builder-item').remove();
        
        if ($('#navBuilderMainNav > .nav-builder-item').length === 0) {
            $('#navBuilderContainer').html(`
                <div class="nav-builder-empty-state text-center py-5">
                    <i class="fas fa-bars fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No navigation items yet</h5>
                    <p class="text-muted">Drag items from the left panel to build your navigation</p>
                </div>
            `);
        }
    }
});

function navBuilderInitSortable() {
    const mainNav = document.getElementById('navBuilderMainNav');
    if (mainNav && !mainNav.sortableInstance) {
        mainNav.sortableInstance = new Sortable(mainNav, {
            animation: 150,
            handle: '.nav-builder-item-header',
            ghostClass: 'dragging',
            forceFallback: true,
            onEnd: function() {
                if ($('#navBuilderMainNav > .nav-builder-item').length > NAV_LIMITS.MAX_PARENT_ITEMS) {
                    alert(`Maximum ${NAV_LIMITS.MAX_PARENT_ITEMS} parent items allowed!`);
                    location.reload();
                }
            }
        });
    }

    $('.nav-builder-item-children').each(function() {
        if (!this.sortableInstance) {
            this.sortableInstance = new Sortable(this, {
                animation: 150,
                handle: '.nav-builder-item-header',
                ghostClass: 'dragging',
                forceFallback: true
            });
        }
    });
}

function navBuilderGetNavigationStructure() {
    const items = [];
    
    $('#navBuilderMainNav > .nav-builder-item').each(function() {
        items.push(navBuilderGetItemData($(this)));
    });
    
    return items; 
}

function navBuilderGetItemData(itemEl) {
    const item = {
        type: itemEl.data('type'),
        title: itemEl.data('title'),
        slug: itemEl.data('slug') || null,
        reference_id: itemEl.data('ref-id') || null,
        url: itemEl.data('url') || null,
        media_id: itemEl.data('media-id') || null,
        image: itemEl.data('image') || null,
        children: []
    };
    
    itemEl.find('> .nav-builder-item-children > .nav-builder-item').each(function() {
        item.children.push(navBuilderGetItemData($(this)));
    });
    
    return item;
}
</script>
@endpush 