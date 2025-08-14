<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Desa Trawas</title>

  <!-- Bootstrap 5 CSS (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    /* Sidebar style */
    .sidebar {
      width: 250px;
      min-height: 100vh;
    }
    .content-area {
      min-height: 100vh;
    }
    /* small screens: let offcanvas handle sidebar */
    @media (max-width: 767.98px) {
      .sidebar { display: none; }
    }
    /* push content right on desktop */
    @media (min-width: 768px) {
      .content-area { margin-left: 250px; }
      .topbar {
        margin-left: 250px;
      }
    }
    /* small top spacing because topbar fixed */
    body { padding-top: 56px; }
  </style>
</head>
<body>

  <!-- Topbar -->
  @include('admin.partials.topbar')

  <!-- Offcanvas for mobile sidebar -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="mobileSidebarLabel">Menu Admin</h5>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
      @include('admin.partials.sidebar')
    </div>
  </div>

  <div class="d-flex">
    <!-- Sidebar (desktop) -->
    <nav class="sidebar bg-light d-none d-md-block position-fixed">
      @include('admin.partials.sidebar')
    </nav>

    <!-- Main content -->
    <main class="content-area flex-fill p-4">
      <div class="container-fluid">
        @yield('content')
      </div>
    </main>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
