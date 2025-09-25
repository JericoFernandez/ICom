<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Professor Dashboard</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background:#f9fafb;
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial;
    }
    .sidebar {
      width:260px;
      min-height:100vh;
      background:#fff;
      border-right:1px solid #e5e7eb;
      padding:1.5rem 1rem;
      display:flex;
      flex-direction:column;
      justify-content:space-between;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 1045;
      transition: transform .3s ease-in-out;
    }
    .sidebar.hide { transform: translateX(-100%); }
    @media (min-width: 992px) { .sidebar { transform: none !important; } }
    .brand { font-weight:700; color:#1976d2; font-size:1.3rem; }
    .pro-badge { background:#e0f2fe; color:#0284c7; font-size:.7rem; padding:2px 6px; border-radius:8px; margin-left:4px; }
    .profile { margin:1.2rem 0; }
    .avatar {
      width:46px; height:46px;
      border-radius:50%;
      background:#334155; color:#fff;
      display:flex; align-items:center; justify-content:center;
      font-weight:600; font-size:1rem;
    }
    .nav-section { margin-top:2rem; }
    .nav-section h6 {
      font-size:.75rem; font-weight:600;
      color:#6b7280; margin-bottom:.5rem;
      text-transform:uppercase;
    }
    .nav-link { color:#374151; font-weight:500; border-radius:8px; }
    .nav-link.active, .nav-link:hover { background:#f3f4f6; color:#1976d2; }
    .content { padding:2rem; margin-left:260px; transition: margin .3s; }
    @media (max-width: 991.98px) { .content { margin-left:0; } }
    .stat-card {
      background:#fff; border-radius:12px; padding:1rem 1.2rem;
      box-shadow:0 2px 4px rgba(0,0,0,0.05);
    }
    .quick-card {
      background:#ecfdf5; border-radius:12px;
      padding:1.2rem; text-align:center; font-weight:600;
    }
  </style>
</head>
<body>

  <!-- Top Navbar for Mobile -->
  <nav class="navbar navbar-light bg-white border-bottom d-lg-none">
    <div class="container-fluid">
      <button class="btn" onclick="toggleSidebar()"><i class="bi bi-list fs-3"></i></button>
      <span class="fw-bold">Professor Dashboard</span>
    </div>
  </nav>

  <!-- Sidebar -->
  <aside id="sidebar" class="sidebar hide">
    <div>
      <div class="d-flex align-items-center justify-content-between">
        <div class="brand">Name Here <span class="pro-badge">PRO</span></div>
        <button class="btn d-lg-none" onclick="toggleSidebar()"><i class="bi bi-x-lg"></i></button>
      </div>

      <div class="profile d-flex align-items-center gap-3">
        <div class="avatar">JS</div>
        <div>
          <div class="fw-semibold">Jacky Sangrones</div>
          <small class="text-muted">Professional Teacher</small>
        </div>
      </div>

      <div class="nav-section">
        <h6>Main</h6>
        <ul class="nav flex-column gap-1">
          <li><a href="#" class="nav-link active"><i class="bi bi-bar-chart me-2"></i> Dashboard</a></li>
          <li><a href="#" class="nav-link d-flex justify-content-between align-items-center">
            <span><i class="bi bi-collection me-2"></i> Content Library</span>
            <span class="badge rounded-pill bg-primary">26</span>
          </a></li>
        </ul>
      </div>

      <div class="nav-section">
        <h6>Account</h6>
        <ul class="nav flex-column gap-1">
          <li><a href="#" class="nav-link"><i class="bi bi-gear me-2"></i> Settings</a></li>
          <li><a href="#" class="nav-link"><i class="bi bi-question-circle me-2 text-danger"></i> Help & Support</a></li>
        </ul>
      </div>
    </div>

    <div>
      <a href="#" class="btn btn-outline-secondary w-100"><i class="bi bi-box-arrow-right me-2"></i> Sign Out</a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="content">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="fw-bold">Welcome back, Jacky</h3>
        <p class="text-muted">Here’s your teaching impact overview and quick actions</p>
      </div>
      <button class="btn btn-primary"><i class="bi bi-upload me-2"></i> Publish Material</button>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
      <div class="col-md-3">
        <div class="stat-card">
          <div class="d-flex align-items-center">
            <i class="bi bi-journal-text fs-1 me-3" style="color: #3BAFDA;"></i>
            <div class="w-100">
              <div class="d-flex justify-content-between align-items-baseline">
                <h4 class="mb-0">23</h4>
                <span class="badge rounded-pill text-bg-success">+12%</span>
              </div>
              <small class="text-muted">Learning Materials</small>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card">
          <div class="d-flex align-items-center">
            <i class="bi bi-eye fs-1 me-3" style="color: #3BAFDA;"></i>
            <div class="w-100">
              <div class="d-flex justify-content-between align-items-baseline">
                <h4 class="mb-0">2.0K</h4>
                <span class="badge rounded-pill text-bg-success">+20%</span>
              </div>
              <small class="text-muted">Total Views</small>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card">
          <div class="d-flex align-items-center">
            <i class="bi bi-people fs-1 me-3" style="color: #3BAFDA;"></i>
            <div class="w-100">
              <div class="d-flex justify-content-between align-items-baseline">
                <h4 class="mb-0">156</h4>
                <span class="badge rounded-pill text-bg-success">+8%</span>
              </div>
              <small class="text-muted">Active Students</small>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card">
          <div class="d-flex align-items-center">
            <i class="bi bi-graph-up fs-1 me-3" style="color: #3BAFDA;"></i>
            <div class="w-100">
              <div class="d-flex justify-content-between align-items-baseline">
                <h4 class="mb-0">88%</h4>
                <span class="badge rounded-pill text-bg-success">+12%</span>
              </div>
              <small class="text-muted">Engagement Rate</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Content Row -->
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100 p-3 d-flex flex-row align-items-center">
          <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:60px; height:60px; background:#68D391">
            <i class="bi bi-play-btn-fill fs-3" style="color: #276749"></i>
          </div>
          <div class="ms-3">
            <h4 class="fw-bold mb-0">10</h4>
            <small class="text-muted">Total Videos</small>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100 p-3 d-flex flex-row align-items-center">
          <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:60px; height:60px; background:#68D391">
            <i class="bi bi-image-fill fs-3" style="color: #276749"></i>
          </div>
          <div class="ms-3">
            <h4 class="fw-bold mb-0">8</h4>
            <small class="text-muted">Total Images</small>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100 p-3 d-flex flex-row align-items-center">
          <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:60px; height:60px; background:#68D391">
            <i class="bi bi-file-earmark-pdf-fill fs-3" style="color: #276749"></i>
          </div>
          <div class="ms-3">
            <h4 class="fw-bold mb-0">5</h4>
            <small class="text-muted">Total PDFs</small>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Activity Card -->
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-header bg-white d-flex justify-content-between align-items-center border-0">
        <h6 class="mb-0 fw-bold">Recent Activity</h6>
        <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
      </div>
      <div class="card-body">
        <ul class="list-unstyled mb-0">
          <li class="d-flex justify-content-between align-items-start mb-3">
            <div>
              <div class="fw-semibold">Uploaded new video</div>
              <small class="text-muted">2 hours ago</small>
            </div>
            <div class="dropdown">
              <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                <i class="bi bi-three-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#">View</a></li>
                <li><a class="dropdown-item" href="#">Edit</a></li>
                <li><a class="dropdown-item" href="#">Delete</a></li>
              </ul>
            </div>
          </li>
          <li class="d-flex justify-content-between align-items-start mb-3">
            <div>
              <div class="fw-semibold">Added a new document</div>
              <small class="text-muted">5 hours ago</small>
            </div>
            <div class="dropdown">
              <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                <i class="bi bi-three-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#">View</a></li>
                <li><a class="dropdown-item" href="#">Edit</a></li>
                <li><a class="dropdown-item" href="#">Delete</a></li>
              </ul>
            </div>
          </li>
          <li class="d-flex justify-content-between align-items-start">
            <div>
              <div class="fw-semibold">Student joined class</div>
              <small class="text-muted">1 day ago</small>
            </div>
            <div class="dropdown">
              <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                <i class="bi bi-three-dots-vertical"></i>
              </button>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#">View</a></li>
                <li><a class="dropdown-item" href="#">Edit</a></li>
                <li><a class="dropdown-item" href="#">Delete</a></li>
              </ul>
            </div>
          </li>
        </ul>
      </div>
    </div>

  </main>

  <script>
    function toggleSidebar() {  
      document.getElementById('sidebar').classList.toggle('hide');
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
