<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Privacy & Security</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fc;
      font-family: 'Inter', sans-serif;
    }
    .sidebar {
      width: 250px;
      min-height: 100vh;
      background: #fff;
      border-right: 1px solid #e5e7eb;
      padding: 1.5rem 1rem;
    }
    .sidebar .nav-link {
      color: #444;
      font-weight: 500;
    }
    .sidebar .nav-link.active {
      background-color: #f0f6ff;
      color: #0d6efd;
      border-radius: 8px;
    }
    .content {
      padding: 2rem;
      flex: 1;
    }
    .settings-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 1rem 1.25rem;
      margin-bottom: 1rem;
    }
    .privacy-notice {
      border-radius: 8px;
      border: 1px solid #fcd9b6;
      background: #fff7ed;
      padding: 1rem;
      font-size: 0.9rem;
    }
    .privacy-notice strong {
      color: #d97706;
    }

    /* Responsive tweaks */
    @media (max-width: 991.98px) {
      .sidebar {
        min-height: auto;
        height: 100%;
      }
      .content {
        padding: 1.5rem 1rem;
      }
      .settings-card {
        flex-direction: column !important;
        align-items: flex-start !important;
      }
      .settings-card > *:last-child {
        margin-top: 0.75rem;
        width: 100%;
      }
    }
  </style>
</head>
<body>
  <!-- Navbar for mobile -->
  <nav class="navbar navbar-light bg-white border-bottom d-lg-none px-3">
    <button class="btn btn-outline-secondary" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas">
      <i class="bi bi-list fs-4"></i>
    </button>
    <span class="fw-bold">Privacy & Security</span>
  </nav>

  <div class="d-flex">
    <!-- Sidebar (desktop) -->
    <div class="sidebar d-none d-lg-flex flex-column">
      <div class="d-flex align-items-center mb-4">
        <i class="bi bi-shield-lock-fill text-primary fs-4 me-2"></i>
        <h5 class="m-0">Icom <span class="badge bg-primary ms-1">PRO</span></h5>
      </div>

      <div class="mb-4">
        <div class="d-flex align-items-center">
          <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center me-2" style="width:40px;height:40px;">
            JS
          </div>
          <div>
            <div class="fw-semibold">Jacky Sangrones</div>
            <small class="text-muted">Professional Teacher</small>
          </div>
        </div>
      </div>

      <div class="flex-grow-1">
        <small class="text-muted d-block mb-2">MAIN</small>
        <ul class="nav flex-column mb-3">
          <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-bar-chart me-2"></i>Dashboard</a></li>
          <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-collection me-2"></i>Learning Materials</a></li>
        </ul>

        <small class="text-muted d-block mb-2">ACCOUNT</small>
        <ul class="nav flex-column mb-3">
          <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#settingsMenu" role="button">
              <i class="bi bi-gear me-2"></i> Settings
            </a>
            <div class="collapse show" id="settingsMenu">
              <ul class="nav flex-column ms-4 mt-2">
                <li><a class="nav-link" href="#">Account</a></li>
                <li><a class="nav-link" href="#">Accessibility</a></li>
                <li><a class="nav-link active" href="#">Privacy & Security</a></li>
                <li><a class="nav-link" href="#">Subscription</a></li>
              </ul>
            </div>
          </li>
        </ul>

        <ul class="nav flex-column mb-3">
          <li><a class="nav-link" href="#"><i class="bi bi-question-circle me-2"></i>Help & Support</a></li>
        </ul>
      </div>

      <div>
        <a href="#" class="btn btn-outline-secondary w-100"><i class="bi bi-box-arrow-right me-2"></i>Sign out</a>
      </div>
    </div>

    <!-- Sidebar Offcanvas (mobile) -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarOffcanvas">
      <div class="offcanvas-body p-0">
        <div class="sidebar d-flex flex-column">
          <!-- Same sidebar content reused -->
          <div class="d-flex align-items-center mb-4">
            <i class="bi bi-shield-lock-fill text-primary fs-4 me-2"></i>
            <h5 class="m-0">Icom <span class="badge bg-primary ms-1">PRO</span></h5>
          </div>

          <div class="mb-4">
            <div class="d-flex align-items-center">
              <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center me-2" style="width:40px;height:40px;">
                JS
              </div>
              <div>
                <div class="fw-semibold">Jacky Sangrones</div>
                <small class="text-muted">Professional Teacher</small>
              </div>
            </div>
          </div>

          <div class="flex-grow-1">
            <small class="text-muted d-block mb-2">MAIN</small>
            <ul class="nav flex-column mb-3">
              <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-bar-chart me-2"></i>Dashboard</a></li>
              <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-collection me-2"></i>Learning Materials</a></li>
            </ul>

            <small class="text-muted d-block mb-2">ACCOUNT</small>
            <ul class="nav flex-column mb-3">
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#settingsMenuMobile" role="button">
                  <i class="bi bi-gear me-2"></i> Settings
                </a>
                <div class="collapse show" id="settingsMenuMobile">
                  <ul class="nav flex-column ms-4 mt-2">
                    <li><a class="nav-link" href="#">Account</a></li>
                    <li><a class="nav-link" href="#">Accessibility</a></li>
                    <li><a class="nav-link active" href="#">Privacy & Security</a></li>
                    <li><a class="nav-link" href="#">Subscription</a></li>
                  </ul>
                </div>
              </li>
            </ul>

            <ul class="nav flex-column mb-3">
              <li><a class="nav-link" href="#"><i class="bi bi-question-circle me-2"></i>Help & Support</a></li>
            </ul>
          </div>

          <div>
            <a href="#" class="btn btn-outline-secondary w-100"><i class="bi bi-box-arrow-right me-2"></i>Sign out</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Content -->
    <div class="content w-100">
      <h3 class="fw-bold mb-4 d-none d-lg-block">Privacy & Security</h3>
      <p class="text-muted mb-4 d-none d-lg-block">Manage your privacy settings and account security</p>

      <!-- Profile Visibility -->
      <div class="settings-card d-flex align-items-center justify-content-between">
        <div>
          <div class="fw-semibold">Profile Visibility</div>
          <small class="text-muted">Control who can see your profile information</small>
        </div>
        <select class="form-select w-auto">
          <option selected>Students and Professional</option>
          <option>Only Students</option>
          <option>Only Professionals</option>
          <option>Private</option>
        </select>
      </div>

      <!-- Learning Progress Sharing -->
      <div class="settings-card d-flex align-items-center justify-content-between">
        <div>
          <div class="fw-semibold">Learning Progress Sharing</div>
          <small class="text-muted">Allow others to see your learning achievements</small>
        </div>
        <div class="form-check form-switch m-0">
          <input class="form-check-input" type="checkbox" checked>
        </div>
      </div>

      <!-- Two-Factor Authentication -->
      <div class="settings-card d-flex align-items-center justify-content-between">
        <div>
          <div class="fw-semibold">Two-Factor Authentication</div>
          <small class="text-muted">Add an extra layer of security to your account</small>
        </div>
        <div class="d-flex align-items-center gap-2">
          <div class="form-check form-switch m-0">
            <input class="form-check-input" type="checkbox">
          </div>
          <button class="btn btn-outline-secondary btn-sm">Setup</button>
        </div>
      </div>

      <!-- Data Collection -->
      <div class="settings-card d-flex align-items-center justify-content-between">
        <div>
          <div class="fw-semibold">Data Collection</div>
          <small class="text-muted">Allow anonymous usage data to improve the platform</small>
        </div>
        <div class="form-check form-switch m-0">
          <input class="form-check-input" type="checkbox" checked>
        </div>
      </div>

      <!-- Privacy Notice -->
      <div class="privacy-notice mt-4">
        <strong>Privacy Notice</strong><br>
        Your learning data helps us improve gesture recognition and create better educational content. All data is anonymized and never shared with third parties.
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
