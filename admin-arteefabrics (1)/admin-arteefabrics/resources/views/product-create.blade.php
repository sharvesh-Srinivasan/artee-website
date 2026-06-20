@include('header')

<div class="container-fluid mt-4">
   <div class="row mb-3">
      <div class="col">
         <h1 class="h3">{{ isset($product) ? 'Edit Product' : 'Add New Product' }}</h1>
         <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
               <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
               <li class="breadcrumb-item"><a href="{{ route('product.index') }}">Products</a></li>
               <li class="breadcrumb-item active" aria-current="page">{{ isset($product) ? 'Edit Product' : 'Add Product' }}</li>
            </ol>
         </nav>
      </div>
      <div class="col-auto">
         <a href="{{ route('product.index') }}" class="btn btn-secondary">Back to Products</a>
      </div>
   </div>

   @if($errors->any())
      <div class="alert alert-danger">
         <ul class="mb-0">
            @foreach($errors->all() as $error)
               <li>{{ $error }}</li>
            @endforeach
         </ul>
      </div>
   @endif

   <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
         <h5 class="mb-0">
            <i class="bi bi-{{ isset($product) ? 'pencil' : 'plus-circle' }} me-2"></i>
            {{ isset($product) ? 'Edit Product Information' : 'Product Information' }}
         </h5>
      </div>
      <div class="card-body">
         <div id="ajaxMessage"></div>
         <form id="productCreateForm" method="POST" action="{{ isset($product) ? url('/product/' . $product->id) : url('/product/magement') }}" enctype="multipart/form-data">
            @csrf
            @if(isset($product))
               @method('PUT')
            @endif

            <!-- Basic Information -->
            <div class="row mb-4">
               <div class="col-12">
                  <h6 class="text-primary mb-3">Basic Information</h6>
               </div>
               
               <div class="col-md-8">
                  <div class="mb-3">
                     <label for="title" class="form-label">Product Name <span class="text-danger">*</span></label>
                     <input type="text" class="form-control" id="title" name="title" 
                            value="{{ old('title', isset($product) ? $product->title : '') }}" required>
                  </div>
               </div>
               
               <div class="col-md-4">
                  <div class="mb-3">
                     <label for="slug" class="form-label">Slug</label>
                     <input type="text" class="form-control" id="slug" name="slug" 
                            value="{{ old('slug', isset($product) ? $product->slug : '') }}" required>
                  </div>
               </div>
               
               <!-- Category -->
<div class="col-md-6">
   <div class="mb-3">
      <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
      
      <div class="custom-select-wrapper">
         <div class="custom-select-header" onclick="toggleDropdown(this)">
            <div class="selected-items-container">
               <span class="selected-placeholder">Select Category</span>
               <div class="selected-items" id="selectedItems"></div>
            </div>
            <svg class="dropdown-icon" viewBox="0 0 24 24" width="20" height="20">
               <path fill="currentColor" d="M7 10l5 5 5-5z"/>
            </svg>
         </div>
         
         <div class="custom-select-dropdown">
            @php
               $selectedIds = [];
               if(isset($product) && $product->category_id) {
                  $selectedIds = is_array($product->category_id) ? $product->category_id : json_decode($product->category_id, true);
               }
            @endphp
            
            @foreach($categories as $category)
               <label class="custom-select-option">
                  <input type="checkbox" name="category_id[]" value="{{ $category->id }}"
                     {{ in_array($category->id, $selectedIds) ? 'checked' : '' }}
                     onchange="updateSelected(this)">
                  <span>{{ $category->name }}</span>
               </label>
            @endforeach
         </div>
      </div>
      
      @error('category_id')
         <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
      @enderror
   </div>
</div>

<style>
   .custom-select-wrapper {
      position: relative;
      width: 100%;
   }

   .custom-select-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 15px;
      border: 2px solid #dee2e6;
      border-radius: 6px;
      background: #fff;
      cursor: pointer;
      transition: all 0.3s ease;
      min-height: 45px;
   }

   .custom-select-header:hover {
      border-color: #6366f1;
   }

   .custom-select-header.active {
      border-color: #6366f1;
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
   }

   .selected-items-container {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      align-items: center;
      flex: 1;
   }

   .selected-placeholder {
      color: #999;
      font-size: 14px;
   }

   .selected-items {
      display: flex;
      gap: 6px;
      flex-wrap: wrap;
   }

   .selected-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #6366f1;
      color: white;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: 500;
   }

   .selected-badge .remove-btn {
      cursor: pointer;
      font-size: 16px;
      font-weight: bold;
      transition: opacity 0.2s;
   }

   .selected-badge .remove-btn:hover {
      opacity: 0.7;
   }

   .dropdown-icon {
      color: #6366f1;
      transition: transform 0.3s ease;
      margin-left: 10px;
      flex-shrink: 0;
   }

   .custom-select-header.active .dropdown-icon {
      transform: rotate(180deg);
   }

   .custom-select-dropdown {
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      background: white;
      border: 2px solid #dee2e6;
      border-top: none;
      border-radius: 0 0 6px 6px;
      max-height: 250px;
      overflow-y: auto;
      display: none;
      z-index: 1000;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
   }

   .custom-select-dropdown.show {
      display: block;
   }

   .custom-select-option {
      display: flex;
      align-items: center;
      padding: 12px 15px;
      cursor: pointer;
      transition: background 0.2s ease;
      border-bottom: 1px solid #f0f0f0;
   }

   .custom-select-option:hover {
      background: #f8f9fa;
   }

   .custom-select-option input[type="checkbox"] {
      margin-right: 10px;
      width: 18px;
      height: 18px;
      cursor: pointer;
      accent-color: #6366f1;
   }

   .custom-select-option span {
      font-size: 14px;
      color: #333;
   }

   .custom-select-option input[type="checkbox"]:checked + span {
      color: #6366f1;
      font-weight: 500;
   }

   .invalid-feedback {
      color: #dc3545;
      font-size: 12px;
      margin-top: 5px;
   }
</style>

<script>
   function toggleDropdown(element) {
      const wrapper = element.parentElement;
      const dropdown = wrapper.querySelector('.custom-select-dropdown');
      const header = wrapper.querySelector('.custom-select-header');
      
      dropdown.classList.toggle('show');
      header.classList.toggle('active');
      
      document.addEventListener('click', function closeDropdown(e) {
         if (!wrapper.contains(e.target)) {
            dropdown.classList.remove('show');
            header.classList.remove('active');
            document.removeEventListener('click', closeDropdown);
         }
      });
   }

   function updateSelected(checkbox) {
      const wrapper = checkbox.closest('.custom-select-wrapper');
      const header = wrapper.querySelector('.custom-select-header');
      const selectedItemsDiv = wrapper.querySelector('#selectedItems');
      const placeholder = header.querySelector('.selected-placeholder');
      const checkboxes = wrapper.querySelectorAll('input[type="checkbox"]:checked');
      
      selectedItemsDiv.innerHTML = '';
      
      if (checkboxes.length === 0) {
         placeholder.style.display = 'inline';
      } else {
         placeholder.style.display = 'none';
         checkboxes.forEach(cb => {
            const label = cb.nextElementSibling.textContent;
            const badge = document.createElement('div');
            badge.className = 'selected-badge';
            badge.innerHTML = `
               ${label}
               <span class="remove-btn" onclick="removeItem(this, '${cb.value}')">×</span>
            `;
            selectedItemsDiv.appendChild(badge);
         });
      }
   }

   function removeItem(element, value) {
      const wrapper = element.closest('.custom-select-wrapper');
      const checkbox = wrapper.querySelector(`input[value="${value}"]`);
      checkbox.checked = false;
      updateSelected(checkbox);
   }

   // Initial load
   document.addEventListener('DOMContentLoaded', function() {
      const checkboxes = document.querySelectorAll('.custom-select-wrapper input[type="checkbox"]');
      checkboxes.forEach(cb => {
         if (cb.checked) {
            updateSelected(cb);
         }
      });
   });
</script>
               
               <div class="col-md-6">
                  <div class="mb-3">
                     <label for="stock" class="form-label">Stock Quantity</label>
                     <input type="number" class="form-control" id="stock" name="stock" 
                            value="{{ old('stock', isset($product) ? $product->stock : 0) }}" min="0">
                  </div>
               </div>
            </div>

            <div class="row">
               <div class="col-md-6">
                  <div class="mb-3">
                     <label for="weight" class="form-label">Weight</label>
                     <input type="text" class="form-control" id="weight" name="weight" 
                            value="{{ old('weight', isset($product) ? $product->weight : 0) }}" min="0">
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="mb-3">
                     <label for="sample_price" class="form-label">Sample price</label>
                     <input type="text" class="form-control" id="sample_price" name="sample_price" 
                            value="{{ old('sample_price', isset($product) ? $product->sample_price : 0) }}" min="0">
                  </div>
               </div>
            </div>

            <!-- Descriptions -->
            <div class="row mb-4">
               <div class="col-12">
                  <h6 class="text-primary mb-3">Product Descriptions</h6>
               </div>
               
               <div class="col-md-6">
                  <div class="mb-3">
                     <label for="small_description" class="form-label">Short Description</label>
                     <textarea class="form-control" id="summernote" name="small_description" rows="3">{{ old('small_description', isset($product) ? $product->small_description : '') }}</textarea>
                  </div>
               </div>
               
               <div class="col-md-6">
                  <div class="mb-3">
                     <label for="big_description" class="form-label">Long Description</label>
                     <textarea class="form-control" id="summernote2" name="big_description" rows="3">{{ old('big_description', isset($product) ? $product->big_description : '') }}</textarea>
                  </div>
               </div>
            </div>

            <!-- Pricing -->
            <div class="row mb-4">
               <div class="col-12">
                  <h6 class="text-primary mb-3">Pricing Information</h6>
               </div>
               
               <div class="col-md-4">
                  <div class="mb-3">
                     <label for="price" class="form-label">Price ($) <span class="text-danger">*</span></label>
                     <input type="number" step="0.01" class="form-control" id="price" name="price" 
                            value="{{ old('price', isset($product) ? $product->price : '') }}" required>
                  </div>
               </div>
               
               <div class="col-md-4">
                  <div class="mb-3">
                     <label for="old_price" class="form-label">Old Price ($)</label>
                     <input type="number" step="0.01" class="form-control" id="old_price" name="old_price" 
                            value="{{ old('old_price', isset($product) ? $product->old_price : '') }}">
                  </div>
               </div>
               
               <div class="col-md-4">
                  <div class="mb-3">
                     <label for="sale_percentage" class="form-label">Sale Percentage (%)</label>
                     <input type="number" step="0.01" class="form-control" id="sale_percentage" name="sale_percentage" 
                            value="{{ old('sale_percentage', isset($product) ? $product->sale_percentage : '') }}">
                  </div>
               </div>
            </div>

            <div class="row">
               <div class="col-12">
                  <h6 class="text-primary mb-3">SKU</h6>
               </div>
               <div class="col-md-12">
                  <div class="mb-3">
                     <label for="sku" class="form-label">SKU</label>
                     <input type="text" class="form-control" id="sku" name="sku" 
                            value="{{ old('sku', isset($product) ? $product->sku : (isset($sku) ? $sku : '')) }}" placeholder="">
                  </div>
               </div>
            </div>

            <!-- Product Options -->
            <div class="row mb-4">
               <div class="col-12">
                  <h6 class="text-primary mb-3">Product Options</h6>
               </div>

               <div class="col-md-6">
                  <div class="mb-3">
                     <label for="solds_item" class="form-label">Items Sold</label>
                     <input type="number" class="form-control" id="solds_item" name="solds_item" 
                            value="{{ old('solds_item', isset($product) ? $product->solds_item : 0) }}" min="0">
                  </div>
               </div>
            </div>

            <!-- Status Flags -->
            <div class="row mb-4">
               <div class="col-12">
                  <h6 class="text-primary mb-3">Product Status</h6>
                  <div class="row">
                     <div class="col-md-1"></div>
                     <div class="col-md-2">
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" id="is_on_sale" name="is_on_sale" value="1" 
                              {{ old('is_on_sale', isset($product) ? $product->is_on_sale : false) ? 'checked' : '' }}>
                           <label class="form-check-label" for="is_on_sale">On Sale</label>
                        </div>
                     </div>
                     <div class="col-md-2">
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" id="hot_sale" name="hot_sale" value="1" 
                              {{ old('hot_sale', isset($product) ? $product->hot_sale : false) ? 'checked' : '' }}>
                           <label class="form-check-label" for="hot_sale">Hot Sale</label>
                        </div>
                     </div>
                     <div class="col-md-2">
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" id="is_new_arrival" name="is_new_arrival" value="1" 
                              {{ old('is_new_arrival', isset($product) ? $product->is_new_arrival : false) ? 'checked' : '' }}>
                           <label class="form-check-label" for="is_new_arrival">New Arrival</label>
                        </div>
                     </div>

                     <div class="col-md-2">
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" id="is_best_seller" name="is_best_seller" value="1" 
                              {{ old('is_best_seller', isset($product) ? $product->is_best_seller : false) ? 'checked' : '' }}>
                           <label class="form-check-label" for="is_best_seller">Best Seller</label>
                        </div>

                     </div>
                     <div class="col-md-2">
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" 
                              {{ old('is_featured', isset($product) ? $product->is_featured : false) ? 'checked' : '' }}>
                           <label class="form-check-label" for="is_featured">Featured</label>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

            <!-- Images with Media Library Integration -->
            <div class="row mb-4">
               <div class="col-12">
                  <h6 class="text-primary mb-3">Product Images</h6>
               </div>
               
               <!-- Main Image -->
               <div class="col-md-6">
                  <div class="mb-3">
                     <label class="form-label">Main Image</label>
                     <div class="image-upload-container">
                        <!-- Image Preview -->
                        <div class="image-preview-wrapper mb-3">
                           <div id="mainImagePreview" class="image-preview border rounded d-flex align-items-center justify-content-center" style="min-height: 200px; background-color: #f8f9fa;">
                              @if(isset($product) && $product->img_src_media_id && $product->img_src_media)
                                 @php
                                    $customProperties = json_decode($product->img_src_media->custom_properties, true);
                                    $imageUrl = $customProperties['cdn_url'] ?? null;
                                 @endphp
                                 @if($imageUrl)
                                    <img src="{{ $imageUrl }}" alt="Main Image">
                                 @else
                                    <span class="text-muted">No image selected</span>
                                 @endif
                              @else
                                 <span class="text-muted">No image selected</span>
                              @endif
                           </div>
                        </div>
                        
                        <!-- Upload Options -->
                        <div class="upload-options d-flex gap-2">
                           <input type="file" class="form-control" id="img_src" name="img_src" accept="image/*" style="display: none;">
                           {{-- <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('img_src').click();">
                              <i class="fas fa-upload me-2"></i>Upload File
                           </button> --}}
                           <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#mediaLibraryModal" 
                                   data-preview-selector="#mainImagePreview" data-input-selector="#img_src_media_id">
                              <i class="fas fa-images me-2"></i>Media Library
                           </button>
                           <button type="button" class="btn btn-outline-danger" onclick="clearMainImage()">
                              <i class="fas fa-trash me-2"></i>Clear
                           </button>
                        </div>
                        
                        <!-- Alt Text -->
                        <div class="mt-3">
                           <label for="img_src_alt" class="form-label">Alt Text</label>
                           <input type="text" class="form-control" id="img_src_alt" name="img_src_alt" 
                                  value="{{ old('img_src_alt', isset($product) ? $product->img_src_alt : '') }}" placeholder="Describe the image">
                        </div>
                        
                        <!-- Hidden input for media library selection -->
                        <input type="hidden" id="img_src_media_id" name="img_src_media_id" 
                               value="{{ old('img_src_media_id', isset($product) ? $product->img_src_media_id : '') }}">
                     </div>
                  </div>
               </div>
               
               <!-- Hover Image -->
               <div class="col-md-6">
                  <div class="mb-3">
                     <label class="form-label">Hover Image</label>
                     <div class="image-upload-container">
                        <!-- Image Preview -->
                        <div class="image-preview-wrapper mb-3">
                           <div id="hoverImagePreview" class="image-preview border rounded d-flex align-items-center justify-content-center" style="min-height: 200px; background-color: #f8f9fa;">
                              @if(isset($product) && $product->img_hover_media_id && $product->img_hover_media)
                                 @php
                                    $hoverCustomProperties = json_decode($product->img_hover_media->custom_properties, true);
                                    $hoverImageUrl = $hoverCustomProperties['cdn_url'] ?? null;
                                 @endphp
                                 @if($hoverImageUrl)
                                    <img src="{{ $hoverImageUrl }}" alt="Hover Image">
                                 @else
                                    <span class="text-muted">No image selected</span>
                                 @endif
                              @else
                                 <span class="text-muted">No image selected</span>
                              @endif
                           </div>
                        </div>
                        
                        <!-- Upload Options -->
                        <div class="upload-options d-flex gap-2">
                           <input type="file" class="form-control" id="img_hover" name="img_hover" accept="image/*" style="display: none;">
                           {{-- <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('img_hover').click();">
                              <i class="fas fa-upload me-2"></i>Upload File
                           </button> --}}
                           <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#mediaLibraryModal" 
                                   data-preview-selector="#hoverImagePreview" data-input-selector="#img_hover_media_id">
                              <i class="fas fa-images me-2"></i>Media Library
                           </button>
                           <button type="button" class="btn btn-outline-danger" onclick="clearHoverImage()">
                              <i class="fas fa-trash me-2"></i>Clear
                           </button>
                        </div>
                        
                        <!-- Alt Text -->
                        <div class="mt-3">
                           <label for="img_hover_alt" class="form-label">Alt Text</label>
                           <input type="text" class="form-control" id="img_hover_alt" name="img_hover_alt" 
                                  value="{{ old('img_hover_alt', isset($product) ? $product->img_hover_alt : '') }}" placeholder="Describe the image">
                        </div>
                        
                        <!-- Hidden input for media library selection -->
                        <input type="hidden" id="img_hover_media_id" name="img_hover_media_id" 
                               value="{{ old('img_hover_media_id', isset($product) ? $product->img_hover_media_id : '') }}">
                     </div>
                  </div>
               </div>

               <!-- Additional Images -->
               <div class="col-12">
                  <div class="mb-3">
                     <label class="form-label">Additional Images</label>
                     <div class="additional-images-container">
                        <!-- Selected Images Display -->
                        <div id="additionalImagesPreview" class="row g-3 mb-3">
                           @if(isset($product) && $product->productImages && $product->productImages->count() > 0)
                              @foreach($product->productImages as $productImage)
                                 @if($productImage->media)
                                    @php
                                       $additionalCustomProperties = json_decode($productImage->media->custom_properties, true);
                                       $additionalImageUrl = $additionalCustomProperties['cdn_url'] ?? null;
                                    @endphp
                                    @if($additionalImageUrl)
                                       <div class="col-md-3 col-sm-4 col-6 additional-image-item" data-media-id="{{ $productImage->media_id }}">
                                          <div class="position-relative">
                                             <img src="{{ $additionalImageUrl }}" class="img-fluid border rounded" style="height: 120px; width: 100%; object-fit: cover;">
                                             <button type="button" class="remove-btn" onclick="removeMediaLibraryImage({{ $productImage->media_id }})">
                                                <i class="fas fa-times"></i>
                                             </button>
                                          </div>
                                       </div>
                                    @endif
                                 @endif
                              @endforeach
                           @endif
                        </div>
                        
                        <!-- Upload Options -->
                        <div class="upload-options d-flex gap-2">
                           <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#mediaLibraryModal" 
                                   data-preview-selector="#additionalImagesPreview" data-input-selector="#additional_images_media_ids" data-multiple="true">
                              <i class="fas fa-images me-2"></i>Select from Media Library
                           </button>
                           <button type="button" class="btn btn-outline-danger" onclick="clearAdditionalImages()">
                              <i class="fas fa-trash me-2"></i>Clear All
                           </button>
                        </div>
                        
                        <div class="form-text">Select multiple images from media library for product gallery</div>
                        
                        <!-- Hidden input for media library selections -->
                        <input type="hidden" id="additional_images_media_ids" name="additional_images_media_ids" 
                               value="{{ old('additional_images_media_ids', '') }}">
                     </div>
                  </div>
               </div>
            </div>

            <div class="row mb-3">
               <div class="col-md-12">
                  <label>Status</label>
                  <select class="form-select" name="status" required>
                     <option>Please Select</option>
                     <option value="1" {{ (isset($product) && $product->status == '1') ? 'selected' : '' }}>Active</option>
                     <option value="2" {{ (isset($product) && $product->status == '2') ? 'selected' : '' }}>Inactive</option>
                  </select>
               </div>
            </div>

            <!-- Submit Buttons -->
            <div class="row">
               <div class="col-12">
                  <div class="d-flex justify-content-end gap-2">
                     <a href="{{ route('product.index') }}" class="btn btn-secondary">Cancel</a>
                     <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>{{ isset($product) ? 'Update Product' : 'Save Product' }}
                     </button>
                  </div>
               </div>
            </div>
         </form>
      </div>
   </div>
</div>

<!-- Include Media Library Modal -->
@include('components.media-library-modal')

@include('footer')

{{-- AJAX and jQuery for form submission --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#summernote').summernote({
            height: 150,   // set editor height
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['font', ['fontsize', 'color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link', 'picture']],
                ['view', ['fullscreen', 'codeview']]
            ]
        });
        $('#summernote2').summernote({
            height: 150,   // set editor height
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['font', ['fontsize', 'color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link', 'picture']],
                ['view', ['fullscreen', 'codeview']]
            ]
        });
    });
</script>
<style>
.image-preview {
    position: relative;
    overflow: hidden;
}

.image-preview img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.additional-image-item {
    position: relative;
}

.additional-image-item .remove-btn {
    position: absolute;
    top: 5px;
    right: 5px;
    background: rgba(220, 53, 69, 0.8);
    color: white;
    border: none;
    border-radius: 50%;
    width: 25px;
    height: 25px;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.additional-image-item .remove-btn:hover {
    background: rgba(220, 53, 69, 1);
}
</style>

<script>
$(document).ready(function() {
    let additionalImagesMediaIds = [];

    // Initialize additional images array for edit mode
    @if(isset($product) && $product->productImages && $product->productImages->count() > 0)
        additionalImagesMediaIds = [
            @foreach($product->productImages as $productImage)
                {{ $productImage->media_id }},
            @endforeach
        ];
    @endif

    // AJAX Setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Form submission
    $('#productCreateForm').on('submit', function(e) {
        e.preventDefault();
        $('#ajaxMessage').html('');
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        var formData = new FormData(this);
        
        // Add additional images media IDs as JSON
        formData.set('additional_images_media_ids', JSON.stringify(additionalImagesMediaIds));
        
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                const isEdit = {{ isset($product) ? 'true' : 'false' }};
                const message = isEdit ? 'Product updated successfully!' : 'Product created successfully!';
                $('#ajaxMessage').html(`<div class="alert alert-success">${message}</div>`);
                
                if (!isEdit) {
                    $('#productCreateForm')[0].reset();
                    clearAllImages();
                }
                window.scrollTo({ top: 0, behavior: 'smooth' });
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        var input = $('[name="' + key + '"]');
                        input.addClass('is-invalid');
                        input.after('<div class="invalid-feedback">' + value[0] + '</div>');
                    });
                    $('#ajaxMessage').html('<div class="alert alert-danger">Please fix the errors below.</div>');
                } else {
                    $('#ajaxMessage').html('<div class="alert alert-danger">An error occurred. Please try again.</div>');
                }
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    });

    // File input handlers
    $('#img_src').on('change', function() {
        handleFilePreview(this, '#mainImagePreview');
        $('#img_src_media_id').val(''); // Clear media library selection
    });

    $('#img_hover').on('change', function() {
        handleFilePreview(this, '#hoverImagePreview');
        $('#img_hover_media_id').val(''); // Clear media library selection
    });

    // Media library selection handler
    document.addEventListener('mediaSelected', function(event) {
        const detail = event.detail;
        const previewSelector = detail.previewSelector;
        const inputSelector = detail.inputSelector;

        if (inputSelector === '#additional_images_media_ids') {
            // Handle multiple images for additional images
            handleMediaLibraryMultipleSelection(detail);
        } else {
            // Handle single image selection
            handleMediaLibrarySelection(detail, previewSelector, inputSelector);
        }
    });

    function handleFilePreview(input, previewSelector) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $(previewSelector).html(`<img src="${e.target.result}" alt="Preview">`);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function handleMediaLibrarySelection(detail, previewSelector, inputSelector) {
        // Set the hidden input value
        $(inputSelector).val(detail.id);
        
        // Update preview
        $(previewSelector).html(`<img src="${detail.url}" alt="Selected Image">`);
        
        // Clear file input if it exists
        const fileInputId = inputSelector.replace('_media_id', '');
        $(fileInputId).val('');
    }

    function handleMediaLibraryMultipleSelection(detail) {
        // Add to media IDs array if not already present
        if (!additionalImagesMediaIds.includes(detail.id)) {
            additionalImagesMediaIds.push(detail.id);
            
            // Update preview
            const imageHtml = `
                <div class="col-md-3 col-sm-4 col-6 additional-image-item" data-media-id="${detail.id}">
                    <div class="position-relative">
                        <img src="${detail.url}" class="img-fluid border rounded" style="height: 120px; width: 100%; object-fit: cover;">
                        <button type="button" class="remove-btn" onclick="removeMediaLibraryImage(${detail.id})">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `;
            $('#additionalImagesPreview').append(imageHtml);
        }
    }

    window.removeMediaLibraryImage = function(mediaId) {
        $(`.additional-image-item[data-media-id="${mediaId}"]`).remove();
        additionalImagesMediaIds = additionalImagesMediaIds.filter(id => id !== mediaId);
    };

    window.clearMainImage = function() {
        $('#mainImagePreview').html('<span class="text-muted">No image selected</span>');
        $('#img_src').val('');
        $('#img_src_media_id').val('');
        $('#img_src_alt').val('');
    };

    window.clearHoverImage = function() {
        $('#hoverImagePreview').html('<span class="text-muted">No image selected</span>');
        $('#img_hover').val('');
        $('#img_hover_media_id').val('');
        $('#img_hover_alt').val('');
    };

    window.clearAdditionalImages = function() {
        $('#additionalImagesPreview').empty();
        $('#additional_images_media_ids').val('');
        additionalImagesMediaIds = [];
    };

    window.clearAllImages = function() {
        clearMainImage();
        clearHoverImage();
        clearAdditionalImages();
    };
});

</script>