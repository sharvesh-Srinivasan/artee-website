<!doctype html>
<html lang="en">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <title><?php echo e(config('app.name')); ?> | Sidebar Mini</title>
  <!--begin::Primary Meta Tags-->
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="title" content="<?php echo e(config('app.name')); ?> | Sidebar Mini" />
  <meta name="author" content="ColorlibHQ" />
  <meta name="description"
    content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS." />
  <meta name="keywords"
    content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard" />
  <!--end::Primary Meta Tags-->
  <!--begin::Fonts-->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
    integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q=" crossorigin="anonymous" />
  <!--end::Fonts-->
  <!--begin::Third Party Plugin(OverlayScrollbars)-->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
    integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg=" crossorigin="anonymous" />
  <!--end::Third Party Plugin(OverlayScrollbars)-->
  <!--begin::Third Party Plugin(Bootstrap Icons)-->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI=" crossorigin="anonymous" />
  <!--end::Third Party Plugin(Bootstrap Icons)-->
  <!--begin::DataTables CSS-->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
  <!-- In your header or before closing body tag -->
<!-- jQuery is loaded in footer.blade.php to avoid duplicate loading -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
  <!--end::DataTables CSS-->
  <!--begin::Custom DataTable Styles-->

  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <style>
    .stock-input {
      background-color: #fff !important;
      color: #000 !important;
      border: 1px solid #ced4da !important;
  }

  .stock-input:focus {
      background-color: #fff !important;
      border-color: #86b7fe !important;
      outline: 0;
      box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
  }

  .stock-input:disabled {
      background-color: #e9ecef !important;
      opacity: 0.6;
  }
    .dataTables_wrapper {
      padding: 1rem !important;
    }

    .dataTables_length select {
      border: 1px solid #dee2e6;
      border-radius: 0.375rem;
      padding: 0.375rem 0.75rem;
    }

    .dataTables_filter input {
      border: 1px solid #dee2e6;
      border-radius: 0.375rem;
      padding: 0.375rem 0.75rem;
    }

    .table-hover tbody tr:hover {
      background-color: rgba(0, 0, 0, .075);
    }

    .badge {
      font-size: 0.75em;
    }

    .btn-sm {
      padding: 0.25rem 0.5rem;
      font-size: 0.875rem;
    }

    .header-actions .btn {
      transition: all 0.2s ease-in-out;
    }

    .header-actions .btn:hover {
      transform: translateY(-1px);
    }

    .card-header {
      border-bottom: 0;
    }

    .table-responsive {
      border-radius: 0 0 0.375rem 0.375rem;
    }

    .dataTables_info {
      color: #6c757d;
      font-size: 0.875rem;
    }

    .dataTables_paginate .paginate_button {
      border-radius: 0.375rem;
      margin: 0 2px;
    }

    .dataTables_paginate .paginate_button.current {
      background: #007bff;
      border-color: #007bff;
      color: white !important;
    }

    .dataTables_paginate .paginate_button:hover {
      background: #0056b3;
      border-color: #0056b3;
      color: white !important;
    }
  </style>
  <!--end::Custom DataTable Styles-->
  <!--begin::Required Plugin(AdminLTE)-->
  <link rel="stylesheet" href="../../../dist/css/adminlte.css" />
  <!--end::Required Plugin(AdminLTE)-->

  <?php
  $headerCode = App\Models\Setting::get('header_code', '');
  ?>

  <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($headerCode)): ?>
    <!--begin::Custom Header Code Injection-->
    <?php echo $headerCode; ?>

    <!--end::Custom Header Code Injection-->
  <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</head>
<!--end::Head-->
<!--begin::Body-->

<body class="layout-fixed sidebar-expand-lg sidebar-mini bg-body-tertiary">
  <!--begin::App Wrapper-->
  <div class="app-wrapper">
    <!--begin::Header-->
    <nav class="app-header navbar navbar-expand bg-body">
      <!--begin::Container-->
      <div class="container-fluid">
        <!--begin::Start Navbar Links-->
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
              <i class="bi bi-list"></i>
            </a>
          </li>
          <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Home</a></li>

        </ul>
        <!--end::Start Navbar Links-->
        <!--begin::End Navbar Links-->
        <ul class="navbar-nav ms-auto">

          <!--end::Fullscreen Toggle-->
          <!--begin::User Menu Dropdown-->
          <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
              <img src="../../../dist/assets/img/user2-160x160.jpg" class="user-image rounded-circle shadow"
                alt="User Image" />
              <span class="d-none d-md-inline"> <?php echo e(auth()->user()->username); ?>

              </span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
              <!--begin::User Image-->
              <li class="user-header text-bg-primary">
                <img src="../../../dist/assets/img/user2-160x160.jpg" class="rounded-circle shadow" alt="User Image" />
                <p>
                  <?php echo e(auth()->user()->username); ?>


                </p>
              </li>

              <!--end::Menu Body-->
              <!--begin::Menu Footer-->
              <li class="user-footer">
                <a href="<?php echo e(route('admin.profile')); ?>" class="btn btn-default btn-flat">Profile</a>
                <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-inline float-end">
                  <?php echo csrf_field(); ?>
                  <button type="submit" class="btn btn-default btn-flat">Sign out</button>
                </form>
              </li>
              <!--end::Menu Footer-->
            </ul>
          </li>
          <!--end::User Menu Dropdown-->
        </ul>
        <!--end::End Navbar Links-->
      </div>
      <!--end::Container-->
    </nav>
    <!--end::Header-->
    <!--begin::Sidebar-->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
      <!--begin::Sidebar Brand-->
      <div class="sidebar-brand">
        <!--begin::Brand Link-->
        <a href="/admin/" class="brand-link">
          <!--begin::Brand Image-->
          <img src="/src/assets/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image opacity-75 shadow" />
          <!--end::Brand Image-->
          <!--begin::Brand Text-->
          <span class="brand-text fw-light"><?php echo e(config('app.name')); ?></span>
          <!--end::Brand Text-->
        </a>
        <!--end::Brand Link-->
      </div>
      <!--end::Sidebar Brand-->
      <!--begin::Sidebar Wrapper-->
      <div class="sidebar-wrapper">
        <nav class="mt-2">
          <!--begin::Sidebar Menu-->
          <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
            <li class="nav-item menu-open">
              <a href="/admin" class="nav-link active">
                <i class="nav-icon bi bi-speedometer"></i>
                <p>
                  Dashboard
                </p>
              </a>
            </li>

            <li class="nav-header">PRODUCTS</li>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('view orders')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.orders')); ?>" class="nav-link">
          <i class="nav-icon bi bi-box-seam-fill"></i>
          <p>
            Orders
          </p>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('view orders')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.invoices.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-file-earmark-text"></i>
          <p>
            Invoices
          </p>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('view shipping zones')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('shipping-zones.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-tree-fill"></i>
          <p>
            Shipments
          </p>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('view products')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('product.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-table"></i>
          <p>
            Product management
          </p>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <li class="nav-header">Cateogry</li>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('view categories')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('categories.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-download"></i>
          <p>Category Management </p>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('view hero sliders')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('hero-sliders.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-ui-checks-grid"></i>
          <p>
            Banner Management
          </p>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('view users')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('users.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-hand-thumbs-up-fill"></i>
          <p>User management</p>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('view seo')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.seo.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-patch-check-fill"></i>
          <p>SEO</p>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('view shipping zones')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.routes.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-tree-fill"></i>
          <p>
            Routes
          </p>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('view shipping zones')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.old-redirects.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-tree-fill"></i>
          <p>
            Old Redirects
          </p>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('view shipping zones')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.contacts.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-tree-fill"></i>
          <p>
            Contact
          </p>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('manage coupons')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('coupons.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-ticket-perforated"></i>
          <p>Coupon Management</p>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('manage coupons')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.abondon.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-cart"></i>
          <p>Abondon Cart</p>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin')): ?>
        <li class="nav-header">User Management</li>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.roles.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-circle-fill"></i>
          <p>Roles Management</p>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin')): ?>

        <li class="nav-item">
          <a href="<?php echo e(route('admin.media.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-images"></i>
          <span>Media Library</span>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.navigation.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-images"></i>
          <span>Navigation</span>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('page-builder.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-file-earmark-text"></i>
          <span>Page Builder</span>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('manage reviews') || auth()->user()->can('view reviews')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.reviews.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-star-half"></i>
          <span>Customer Reviews</span>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('manage taxes')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('taxes.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-cash-coin"></i>
          <span>Tax Management</span>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('view transactions')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.transactions.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-credit-card-2-front"></i>
          <span>Transactions</span>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('view blog posts')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.blog-posts.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-journal-text"></i>
          <span>Blog Posts</span>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.blog-categories.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-folder2-open"></i>
          <span>Blog Categories</span>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin') || auth()->user()->can('view page')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.pages.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-file-earmark-text"></i>
          <span>Page Management</span>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.footer.edit')); ?>" class="nav-link">
          <i class="nav-icon bi bi-file-earmark-text"></i>
          <span>Footer Management</span>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.support.sessions.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-chat-dots"></i>
          <span>Support Management</span>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.menu.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-menu-button-wide"></i>
          <span>Header Menu Management</span>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


            <!-- 
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.file-open')); ?>" class="nav-link">
          <i class="nav-icon bi bi-layout-text-window-reverse"></i>
          <span>Open File Manager</span>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
 -->

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.settings.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-gear"></i>
          <span>Settings</span>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.bunny.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-gear"></i>
          <span>Bunny</span>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>






            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->hasRole('super admin')): ?>
        <li class="nav-item">
          <a href="<?php echo e(route('admin.backup.index')); ?>" class="nav-link">
          <i class="nav-icon bi bi-archive"></i>
          <span>Backup Management</span>
          </a>
        </li>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
          </ul>
          <!--end::Sidebar Menu-->
        </nav>
      </div>
      <!--end::Sidebar Wrapper-->
    </aside>
    <!--end::Sidebar-->
    <!--begin::App Main-->
    <main class="app-main"><?php /**PATH D:\Deepanjan-client\wetransfer_artee-website_2026-02-04_1412\admin-arteefabrics (1)\admin-arteefabrics\resources\views////header.blade.php ENDPATH**/ ?>