@include('header')

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4>Edit Product</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <!-- Product Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">Product Title</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $product->title) }}" required oninput="generateSlug()">
                        </div>
                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug</label>
                            <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $product->slug) }}" required>
                        </div>
                        <script>
                        function slugify(text) {
                            return text.toString().toLowerCase()
                                .replace(/\s+/g, '-')           // Replace spaces with -
                                .replace(/[^a-z0-9\-]/g, '')   // Remove all non-alphanumeric except -
                                .replace(/\-+/g, '-')          // Replace multiple - with single -
                                .replace(/^-+|-+$/g, '');       // Trim - from start/end
                        }
                        let slugManuallyEdited = false;
                        document.getElementById('slug').addEventListener('input', function() {
                            slugManuallyEdited = true;
                        });
                        function generateSlug() {
                            if (slugManuallyEdited) return;
                            const title = document.getElementById('title').value;
                            document.getElementById('slug').value = slugify(title);
                        }
                        </script>

                        <!-- Price and Old Price -->
                        <div class="row mb-3">
                            <div class="col">
                                <label for="price" class="form-label">Price ($)</label>
                                <input type="number" step="0.01" name="price" id="price" class="form-control" value="{{ old('price', $product->price) }}" required>
                            </div>
                            <div class="col">
                                <label for="old_price" class="form-label">Old Price ($)</label>
                                <input type="number" step="0.01" name="old_price" id="old_price" class="form-control" value="{{ old('old_price', $product->old_price) }}">
                            </div>
                        </div>
                        <!-- Size and Color Variants -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="text-primary mb-3">Product Options</h6>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sizes" class="form-label">Sizes (comma separated)</label>
                                    <input type="text" class="form-control" id="sizes" name="sizes"
                                        value="{{ old('sizes', is_array($product->sizes) ? implode(',', $product->sizes) : $product->sizes) }}"
                                        placeholder="S, M, L, XL">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="colors" class="form-label">Colors (comma separated)</label>
                                    <input type="text" class="form-control" id="colors" name="colors"
                                        value="{{ old('colors', is_array($product->colors) ? implode(',', $product->colors) : $product->colors) }}"
                                        placeholder="Red, Blue, Green">
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="small_description" class="form-label">Short Description</label>
                            <textarea name="small_description" id="small_description" class="form-control" rows="2">{{ old('small_description', $product->small_description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="big_description" class="form-label">Full Description</label>
                            <textarea name="big_description" id="big_description" class="form-control" rows="4">{{ old('big_description', $product->big_description) }}</textarea>
                        </div>

                        <!-- Image Upload -->
                        <div class="mb-3">
                            <label class="form-label">Product Image</label>
                            <input type="file" name="img_src" id="img_src" class="form-control" accept="image/*" onchange="previewMainImage(event)">
                            <div class="mt-2">
                                <img id="mainImagePreview" src="{{ old('img_src', $product->img_src ?  $product->img_src : 'https://placehold.co/300x300') }}" alt="Main Image Preview" style="max-width: 200px; max-height: 200px;">
                            </div>
                        </div>
                        <script>
                        function previewMainImage(event) {
                            const input = event.target;
                            const preview = document.getElementById('mainImagePreview');
                            if (input.files && input.files[0]) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    preview.src = e.target.result;
                                }
                                reader.readAsDataURL(input.files[0]);
                            }
                        }
                        </script>

                        <!-- Category -->
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category</label>
                            <select name="category_id" id="category_id" class="form-select">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Stock, SKU, Vendor -->
                        <div class="row mb-3">
                            <div class="col">
                                <label for="stock" class="form-label">Stock</label>
                                <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', $product->stock) }}">
                            </div>
                            <div class="col">
                                <label for="sku" class="form-label">SKU</label>
                                <input type="text" name="sku" id="sku" class="form-control" value="{{ old('sku', $product->sku) }}">
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('product.index') }}" class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-success">Update Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

      </main>
      <!--end::App Main-->
      <!--begin::Footer-->
      <footer class="app-footer">
        <!--begin::To the end-->
        <div class="float-end d-none d-sm-inline">Anything you want</div>
        <!--end::To the end-->
        <!--begin::Copyright-->
        <strong>
          Copyright &copy; 2014-2024&nbsp;
          <a href="https://adminlte.io" class="text-decoration-none">AdminLTE.io</a>.
        </strong>
        All rights reserved.
        <!--end::Copyright-->
      </footer>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
      integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ="
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
      integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="../../../dist/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com"></script>
<!-- Tailwind Config -->
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          primary: '#1e293b', // slate-800
          accent: '#0f172a',  // slate-900
        },
        fontFamily: {
          sans: ['Inter', 'system-ui', 'sans-serif'],
        }
      }
    }
  }
</script>

    <!--end::OverlayScrollbars Configure-->
    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>

