<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Learning Hub</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex">
  <!-- Sidebar -->
  <div class="bg-white border-end vh-100 p-3" style="width: 250px;">
    <div class="d-flex align-items-center mb-4">
      <span class="fs-4 fw-bold text-primary">Icom</span>
      <span class="badge bg-primary ms-2">PRO</span>
    </div>

    <!-- Profile -->
    <div class="d-flex align-items-center mb-4">
      <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center me-2" style="width:40px; height:40px;">JS</div>
      <div>
        <div class="fw-semibold">Jacky Sangrones</div>
        <small class="text-muted">Professional Teacher</small>
      </div>
    </div>

    <!-- Nav -->
    <h6 class="text-muted text-uppercase small mb-2">Main</h6>
    <ul class="nav flex-column mb-3">
      <li class="nav-item">
        <a href="#" class="nav-link text-dark"><i class="bi bi-bar-chart me-2"></i> Dashboard</a>
      </li>
      <li class="nav-item">
        <a href="#" class="nav-link active bg-light fw-semibold"><i class="bi bi-collection me-2"></i> Learning Hub</a>
      </li>
    </ul>

    <h6 class="text-muted text-uppercase small mb-2">Account</h6>
    <ul class="nav flex-column mb-3">
      <li class="nav-item">
        <a href="#" class="nav-link text-dark"><i class="bi bi-gear me-2"></i> Settings</a>
      </li>
      <li class="nav-item">
        <a href="#" class="nav-link text-dark"><i class="bi bi-question-circle me-2 text-danger"></i> Help & Support</a>
      </li>
    </ul>

    <a href="#" class="btn btn-outline-secondary w-100"><i class="bi bi-box-arrow-right me-2"></i> Sign out</a>
  </div>

  <!-- Main Content -->
  <div class="flex-grow-1 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="fw-bold">Learning Hub</h3>
      <button class="btn btn-info text-white"><i class="bi bi-play-circle me-1"></i> Start Practice</button>
    </div>
    <p class="text-muted">Access videos, images, PDFs and practice sign language.</p>

    <!-- Search -->
    <div class="d-flex mb-3 gap-2">
      <input type="text" class="form-control" placeholder="Search a content...">
      <button class="btn btn-primary">Search</button>
    </div>

    <!-- Filters -->
    <div class="d-flex gap-2 mb-4 flex-wrap">
      <button class="btn btn-outline-primary active">All (23)</button>
      <button class="btn btn-outline-primary">Videos (12)</button>
      <button class="btn btn-outline-primary">Images (8)</button>
      <button class="btn btn-outline-primary">PDFs (8)</button>
      <button class="btn btn-outline-secondary"><i class="bi bi-list"></i></button>
    </div>

    <!-- All Materials -->
    <h5 class="fw-semibold mb-3">All Materials</h5>
    <div class="row g-3">
      <!-- Card -->
      <div class="col-md-4">
        <div class="card shadow-sm border-0">
          <!-- Image Placeholder -->
          <img src="https://via.placeholder.com/400x200?text=Material+Preview" class="card-img-top" alt="Preview">
          <div class="card-body">
            <span class="badge bg-success float-end">Published</span>
            <h6 class="fw-semibold">Advanced ASL Grammar Structures</h6>
            <div class="text-muted small mb-2"><i class="bi bi-camera-video me-1"></i> Video · 24 min · 2 days ago</div>
            <div class="d-flex justify-content-between small text-muted mb-3">
              <span><i class="bi bi-eye me-1"></i>156 Views</span>
              <span><i class="bi bi-check2-circle me-1"></i>87% Completion</span>
              <span><i class="bi bi-star-fill text-warning me-1"></i>4.8</span>
            </div>
            <div class="d-flex justify-content-between">
              <div class="d-flex gap-2">
                <button class="btn btn-sm btn-primary">Edit</button>
                <button class="btn btn-sm btn-outline-secondary">Copy</button>
              </div>
              <button class="btn btn-sm btn-outline-secondary">Share</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Another Card -->
      <div class="col-md-4">
        <div class="card shadow-sm border-0">
          <img src="https://via.placeholder.com/400x200?text=Material+Preview" class="card-img-top" alt="Preview">
          <div class="card-body">
            <span class="badge bg-success float-end">Published</span>
            <h6 class="fw-semibold">Fingerspelling Speed Practice</h6>
            <div class="text-muted small mb-2"><i class="bi bi-camera-video me-1"></i> Video · 24 min · 2 days ago</div>
            <div class="d-flex justify-content-between small text-muted mb-3">
              <span><i class="bi bi-eye me-1"></i>1 Views</span>
              <span><i class="bi bi-check2-circle me-1"></i>87% Completion</span>
              <span><i class="bi bi-star text-muted me-1"></i>-</span>
            </div>
            <div class="d-flex justify-content-between">
              <div class="d-flex gap-2">
                <button class="btn btn-sm btn-primary">Edit</button>
                <button class="btn btn-sm btn-outline-secondary">Copy</button>
              </div>
              <button class="btn btn-sm btn-outline-secondary">Share</button>
            </div>
          </div>
        </div>
      </div>

      <!-- PDF Card -->
      <div class="col-md-4">
        <div class="card shadow-sm border-0">
          <img src="https://via.placeholder.com/400x200?text=PDF+Preview" class="card-img-top" alt="Preview">
          <div class="card-body">
            <span class="badge bg-success float-end">Published</span>
            <h6 class="fw-semibold">Advanced ASL Grammar Structures</h6>
            <div class="text-muted small mb-2"><i class="bi bi-file-earmark-pdf me-1"></i> PDF · 24 pages · 2 days ago</div>
            <div class="d-flex justify-content-between small text-muted mb-3">
              <span><i class="bi bi-download me-1"></i>203 Downloads</span>
            </div>
            <div class="d-flex justify-content-between">
              <div class="d-flex gap-2">
                <button class="btn btn-sm btn-primary">Edit</button>
                <button class="btn btn-sm btn-outline-secondary">Copy</button>
              </div>
              <button class="btn btn-sm btn-outline-secondary">Share</button>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
