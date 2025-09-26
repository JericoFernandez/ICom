<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Accessibility Settings</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
    }
    .sidebar {
      width: 260px;
      min-height: 100vh;
      background: #fff;
      border-right: 1px solid #dee2e6;
    }
    .sidebar .nav-link {
      color: #333;
      border-radius: .375rem;
    }
    .sidebar .nav-link.active {
      background-color: #f1f3f5;
      font-weight: 500;
    }
    .sidebar .nav-link i {
      margin-right: .75rem;
    }
    .setting-item {
      background: #fff;
      border-radius: .75rem;
      padding: 1rem 1.25rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: .75rem;
      border: 1px solid #e9ecef;
    }
    .setting-item h6 {
      margin: 0;
      font-weight: 600;
    }
    .setting-item small {
      color: #6c757d;
    }
    .badge-enabled {
      background-color: #d1e7dd;
      color: #0f5132;
      font-size: 0.75rem;
      padding: 0.25rem .5rem;
      border-radius: .375rem;
      margin-left: .5rem;
    }
  </style>
</head>
<body>

<div class="d-flex">
  <!-- Sidebar -->
  <div class="sidebar p-3">
    <h5 class="mb-4 d-flex align-items-center">
      <i class="bi bi-mortarboard-fill text-primary me-2"></i> Icom <span class="badge bg-info ms-1">PRO</span>
    </h5>

    <!-- User -->
    <div class="d-flex align-items-center mb-4">
      <div class="rounded-circle bg-dark text-white d-flex justify-content-center align-items-center" style="width:40px; height:40px;">JS</div>
      <div class="ms-2">
        <strong>Jacky Sangrones</strong><br>
        <small class="text-muted">Professional Teacher</small>
      </div>
    </div>

    <h6 class="text-muted mb-2">MAIN</h6>
    <nav class="nav flex-column mb-3">
      <a href="#" class="nav-link"><i class="bi bi-bar-chart"></i> Dashboard</a>
      <a href="#" class="nav-link"><i class="bi bi-collection"></i> Learning Materials <span class="badge bg-light text-dark ms-auto">26</span></a>
    </nav>

    <h6 class="text-muted mb-2">ACCOUNT</h6>
    <nav class="nav flex-column mb-3">
      <a href="#" class="nav-link"><i class="bi bi-gear"></i> Settings</a>
      <a href="#" class="nav-link active ms-3"><i class="bi bi-universal-access-circle"></i> Accessibility</a>
      <a href="#" class="nav-link ms-3"><i class="bi bi-shield-lock"></i> Privacy & Security</a>
      <a href="#" class="nav-link ms-3"><i class="bi bi-credit-card"></i> Subscription</a>
    </nav>

    <a href="#" class="nav-link text-danger"><i class="bi bi-question-circle"></i> Help & Support</a>

    <div class="mt-4">
      <button class="btn btn-outline-secondary w-100">
        <i class="bi bi-box-arrow-right"></i> Sign out
      </button>
    </div>
  </div>

  <!-- Main Content -->
  <div class="flex-grow-1 p-4">
    <h3 class="fw-bold mb-3">Accessibility</h3>
    <p class="text-muted mb-4">Customize accessibility features for optimal learning</p>

    <!-- Accessibility Toggles -->
    <div class="setting-item">
      <div>
        <h6>Auto-Generated Captions <span class="badge-enabled">ENABLED</span></h6>
        <small>Automatically display captions for all video content</small>
      </div>
      <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" checked>
      </div>
    </div>

    <div class="setting-item">
      <div>
        <h6>Gesture Descriptions</h6>
        <small>Show detailed text descriptions of sign language gestures</small>
      </div>
      <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" checked>
      </div>
    </div>

    <div class="setting-item">
      <div>
        <h6>High Contrast Mode</h6>
        <small>Increase contrast for better visibility</small>
      </div>
      <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox">
      </div>
    </div>

    <div class="setting-item">
      <div>
        <h6>Screen Reader Compatibility</h6>
        <small>Optimize interface for screen reading software</small>
      </div>
      <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" checked>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
