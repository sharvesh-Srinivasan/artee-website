@include('../header')


      <div class="container-fluid">
  <div class="card mt-2 mb-2">
    <div class="card-header bg-primary text-white">
      <h3 class="card-title">Edit Shipping Zone</h3>
    </div>
    <div class="card-body">
      <form action="{{ route('shipping-zones.update', $shippingZone) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
          <label for="name">Name</label>
          <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $shippingZone->name) }}" required>
        </div>
        <div class="form-group">
          <label for="regions">Pin code</label>
          <textarea 
            name="regions" 
            id="regions" 
            class="form-control" 
            rows="3" 
            placeholder="e.g. 560091, 560079, 560012"
            required>{{ old('regions', implode(',', $shippingZone->regions)) }}</textarea>
          <small class="form-text text-muted">Enter multiple regions separated by commas.</small>
        </div>
        <div class="form-group">
          <label for="rate">Rate ($)</label>
          <input type="number" step="0.01" name="rate" id="rate" class="form-control" value="{{ old('rate', $shippingZone->shippingRates->first()?->rate ?? '') }}" required>
        </div>
        <div class="form-group">
          <label for="method">Shipping Method</label>
          <select name="method" id="method" class="form-control">
            @php $currentMethod = old('method', $shippingZone->shippingRates->first()?->method ?? 'Flat'); @endphp
            <option value="Flat" {{ $currentMethod == 'Flat' ? 'selected' : '' }}>Flat</option>
            <option value="Free" {{ $currentMethod == 'Free' ? 'selected' : '' }}>Free</option>
            <option value="API" {{ $currentMethod == 'API' ? 'selected' : '' }}>API</option>
          </select>
        </div>
        <div class="form-group">
          <label for="free_shipping_over">Free Shipping Over ($)</label>
          <input type="number" step="0.01" name="free_shipping_over" id="free_shipping_over" class="form-control" value="{{ old('free_shipping_over', $shippingZone->shippingRates->first()?->free_shipping_over ?? '') }}">
        </div>
        <div class="btn-group mt-2 float-end">
          <button type="submit" class="btn btn-primary">Update</button>
          <a href="{{ route('shipping-zones.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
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
    <!--end::OverlayScrollbars Configure-->
    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>

