<?php $__env->startSection('title', 'Admin Dashboard'); ?>
<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="<?php echo e(asset('dist/css/adminlte.css')); ?>" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css" crossorigin="anonymous" />
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!--begin::App Wrapper-->
<div class="app-wrapper">
  <!--begin::App Main-->
  <main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
      <div class="container-fluid">
        <div class="row">
          <div class="col-sm-6"><h3 class="mb-0">Dashboard</h3></div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!--end::App Content Header-->
    <!--begin::App Content-->
    <div class="app-content">
      <div class="container-fluid">
        
        <!-- Maintenance Section -->
        <div class="row mb-3">
            <div class="col-md-12">
                <div class="card shadow-sm border-warning">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0"><i class="bi bi-tools"></i> System Maintenance</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Cache Clear Button -->
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div class="d-flex flex-column gap-2">
                                    <button class="btn btn-info btn-sm" id="clearCacheBtn">
                                        <i class="bi bi-arrow-clockwise"></i> Clear Cache
                                    </button>
                                    <small class="text-muted">Clears application cache, views & config</small>
                                </div>
                            </div>

                            <!-- Log Clear Button -->
                            <div class="col-md-4 mb-3 mb-md-0">
                                <div class="d-flex flex-column gap-2">
                                    <button class="btn btn-danger btn-sm" id="clearLogsBtn">
                                        <i class="bi bi-trash"></i> Clear Logs
                                    </button>
                                    <small class="text-muted">Clears Laravel log file</small>
                                </div>
                            </div>

                            <!-- Log Storage Info -->
                            <div class="col-md-4">
                                <div class="alert alert-info mb-0 p-2">
                                    <small>
                                        <strong>Log File Size:</strong> <span id="logStorageSize">Loading...</span>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
          <!-- Small boxes (Stat box) -->
          <div class="col-lg-3 col-6">
            <div class="small-box text-bg-primary">
              <div class="inner">
                <h3><?php echo e($newOrders); ?></h3>
                <p>New Orders</p>
              </div>
              <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M2.25 2.25a.75.75 0 000 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 00-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 000-1.5H5.378A2.25 2.25 0 017.5 15h11.218a.75.75 0 00.674-.421 60.358 60.358 0 002.96-7.228.75.75 0 00-.525-.965A60.864 60.864 0 005.68 4.509l-.232-.867A1.875 1.875 0 003.636 2.25H2.25zM3.75 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zM16.5 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z"></path>
              </svg>
              <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
              </a>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box text-bg-success">
              <div class="inner">
                <h3><?php echo e($totalOrders); ?></h3>
                <p>Total Orders</p>
              </div>
              <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M18.375 2.25c-1.035 0-1.875.84-1.875 1.875v15.75c0 1.035.84 1.875 1.875 1.875h.75c1.035 0 1.875-.84 1.875-1.875V4.125c0-1.036-.84-1.875-1.875-1.875h-.75zM9.75 8.625c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v11.25c0 1.035-.84 1.875-1.875 1.875h-.75a1.875 1.875 0 01-1.875-1.875V8.625zM3 13.125c0-1.036.84-1.875 1.875-1.875h.75c1.036 0 1.875.84 1.875 1.875v6.75c0 1.035-.84 1.875-1.875 1.875h-.75A1.875 1.875 0 013 19.875v-6.75z"></path>
              </svg>
              <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
              </a>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box text-bg-warning">
              <div class="inner">
                <h3><?php echo e($userRegistrations); ?></h3>
                <p>User Registrations</p>
              </div>
              <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M6.25 6.375a4.125 4.125 0 118.25 0 4.125 4.125 0 01-8.25 0zM3.25 19.125a7.125 7.125 0 0114.25 0v.003l-.001.119a.75.75 0 01-.363.63 13.067 13.067 0 01-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 01-.364-.63l-.001-.122zM19.75 7.5a.75.75 0 00-1.5 0v2.25H16a.75.75 0 000 1.5h2.25v2.25a.75.75 0 001.5 0v-2.25H22a.75.75 0 000-1.5h-2.25V7.5z"></path>
              </svg>
              <a href="#" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
              </a>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box text-bg-danger">
              <div class="inner">
                <h3><?php echo e($totalProducts); ?></h3>
                <p>Total Products</p>
              </div>
              <svg class="small-box-icon" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path clip-rule="evenodd" fill-rule="evenodd" d="M2.25 13.5a8.25 8.25 0 018.25-8.25.75.75 0 01.75.75v6.75H18a.75.75 0 01.75.75 8.25 8.25 0 01-16.5 0z"></path>
                <path clip-rule="evenodd" fill-rule="evenodd" d="M12.75 3a.75.75 0 01.75-.75 8.25 8.25 0 018.25 8.25.75.75 0 01-.75.75h-7.5a.75.75 0 01-.75-.75V3z"></path>
              </svg>
              <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
              </a>
            </div>
          </div>
        </div>
        <!-- /.row -->
        <div class="row">
          <div class="col-lg-7 connectedSortable">
            <div class="card mb-4">
              <div class="card-header"><h3 class="card-title">Sales Value</h3></div>
              <div class="card-body"><div id="revenue-chart"></div></div>
            </div>
            
          </div>
          <div class="col-lg-5 connectedSortable">
            <div class="card text-white bg-primary bg-gradient border-primary mb-4">
              <div class="card-header border-0">
                <h3 class="card-title">Sales Value</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-primary btn-sm" data-lte-toggle="card-collapse">
                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                  </button>
                </div>
              </div>
              <div class="card-body"><div id="world-map" style="height: 220px"></div></div>
              <div class="card-footer border-0">
                <div class="row">
                  <div class="col-4 text-center">
                    <div id="sparkline-1" class="text-dark"></div>
                    <div class="text-white">Visitors</div>
                  </div>
                  <div class="col-4 text-center">
                    <div id="sparkline-2" class="text-dark"></div>
                    <div class="text-white">Online</div>
                  </div>
                  <div class="col-4 text-center">
                    <div id="sparkline-3" class="text-dark"></div>
                    <div class="text-white">Sales</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- /.row (main row) -->
      </div>
    </div>
    <!--end::App Content-->
  </main>
  <!--end::App Main-->
</div>
<!--end::App Wrapper-->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="<?php echo e(asset('dist/js/adminlte.js')); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js" crossorigin="anonymous"></script>
    <script>
      // OverlayScrollbars
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector('.sidebar-wrapper');
        if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: 'os-theme-light',
              autoHide: 'leave',
              clickScroll: true,
            },
          });
        }
      });
      // SortableJS
      const connectedSortables = document.querySelectorAll('.connectedSortable');
      connectedSortables.forEach((connectedSortable) => {
        let sortable = new Sortable(connectedSortable, {
          group: 'shared',
          handle: '.card-header',
        });
      });
      const cardHeaders = document.querySelectorAll('.connectedSortable .card-header');
      cardHeaders.forEach((cardHeader) => {
        cardHeader.style.cursor = 'move';
      });
      // ApexCharts
      const salesChartOptions = {
        series: [{
          name: 'Sales',
          data: <?php echo json_encode($chartValues, 15, 512) ?>
        }],
        chart: { height: 300, type: 'area', toolbar: { show: false } },
        xaxis: { categories: <?php echo json_encode($chartLabels, 15, 512) ?> },
        legend: { show: false },
        colors: ['#0d6efd'],
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth' },
        tooltip: { x: { format: 'MMMM yyyy' } },
      };
      const salesChart = new ApexCharts(document.querySelector('#revenue-chart'), salesChartOptions);
      salesChart.render();
      // jsVectorMap
      const map = new jsVectorMap({ selector: '#world-map', map: 'world' });
      // Sparklines
      const option_sparkline1 = {
        series: [{ data: [1000, 1200, 920, 927, 931, 1027, 819, 930, 1021] }],
        chart: { type: 'area', height: 50, sparkline: { enabled: true } },
        stroke: { curve: 'straight' },
        fill: { opacity: 0.3 },
        yaxis: { min: 0 },
        colors: ['#DCE6EC'],
      };
      const sparkline1 = new ApexCharts(document.querySelector('#sparkline-1'), option_sparkline1);
      sparkline1.render();
      const option_sparkline2 = {
        series: [{ data: [515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921] }],
        chart: { type: 'area', height: 50, sparkline: { enabled: true } },
        stroke: { curve: 'straight' },
        fill: { opacity: 0.3 },
        yaxis: { min: 0 },
        colors: ['#DCE6EC'],
      };
      const sparkline2 = new ApexCharts(document.querySelector('#sparkline-2'), option_sparkline2);
      sparkline2.render();
      const option_sparkline3 = {
        series: [{ data: [15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21] }],
        chart: { type: 'area', height: 50, sparkline: { enabled: true } },
        stroke: { curve: 'straight' },
        fill: { opacity: 0.3 },
        yaxis: { min: 0 },
        colors: ['#DCE6EC'],
      };
      const sparkline3 = new ApexCharts(document.querySelector('#sparkline-3'), option_sparkline3);
      sparkline3.render();

      // ===== CACHE & LOG CLEAR FUNCTIONALITY =====

      // Load log storage size on page load
      function loadLogStorageSize() {
          $.ajax({
              url: '<?php echo e(route("products.log.size")); ?>',
              method: 'GET',
              success: function(response) {
                  if(response.success) {
                      $('#logStorageSize').text(response.size);
                  } else {
                      $('#logStorageSize').text('N/A');
                  }
              },
              error: function() {
                  $('#logStorageSize').text('Error');
              }
          });
      }

      // Clear Cache
      $('#clearCacheBtn').on('click', function() {
          if(confirm('Are you sure you want to clear the cache? This might impact performance temporarily.')) {
              var btn = $(this);
              var originalText = btn.html();
              
              btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Clearing...');

              $.ajax({
                  url: '<?php echo e(route("products.clear.cache")); ?>',
                  method: 'POST',
                  data: {
                      _token: '<?php echo e(csrf_token()); ?>'
                  },
                  success: function(response) {
                      if(response.success) {
                          showAlert('success', '✓ ' + response.message);
                      } else {
                          showAlert('danger', '✗ ' + response.message);
                      }
                  },
                  error: function(xhr) {
                      var message = xhr.responseJSON?.message || 'An error occurred';
                      showAlert('danger', '✗ Error: ' + message);
                  },
                  complete: function() {
                      btn.prop('disabled', false).html(originalText);
                  }
              });
          }
      });

      // Clear Logs
      $('#clearLogsBtn').on('click', function() {
          if(confirm('Are you sure you want to clear the logs? This action cannot be undone.')) {
              var btn = $(this);
              var originalText = btn.html();
              
              btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Clearing...');

              $.ajax({
                  url: '<?php echo e(route("products.clear.logs")); ?>',
                  method: 'POST',
                  data: {
                      _token: '<?php echo e(csrf_token()); ?>'
                  },
                  success: function(response) {
                      if(response.success) {
                          showAlert('success', '✓ ' + response.message);
                          // Reload log size after clearing
                          setTimeout(loadLogStorageSize, 1000);
                      } else {
                          showAlert('danger', '✗ ' + response.message);
                      }
                  },
                  error: function(xhr) {
                      var message = xhr.responseJSON?.message || 'An error occurred';
                      showAlert('danger', '✗ Error: ' + message);
                  },
                  complete: function() {
                      btn.prop('disabled', false).html(originalText);
                  }
              });
          }
      });

      // Helper function to show alerts
      function showAlert(type, message) {
          var alertClass = 'alert-' + type;
          var alertHTML = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">' +
                          message +
                          '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                          '</div>';
          
          // Insert alert at the top of the content
          $('.app-content .container-fluid').prepend(alertHTML);
          
          // Auto dismiss after 5 seconds
          setTimeout(function() {
              $('.alert').fadeOut(function() {
                  $(this).remove();
              });
          }, 5000);
      }

      // Load log size on page load
      $(document).ready(function() {
          loadLogStorageSize();
      });
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\Deepanjan-client\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>