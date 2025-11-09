<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/profile-settings.css">
    <title>Profile Settings</title>
</head>

<body>
    <!-- Top Navbar for Mobile -->
    <nav class="navbar navbar-light bg-white border-bottom d-lg-none">
        <div class="container-fluid">
            <button class="btn" onclick="toggleSidebar()"><i class="bi bi-list fs-3"></i></button>
            <span class="fw-bold">Profile Settings</span>
        </div>
    </nav>
    
    <?php
        include 'components/sidebar-student.php';
        $currentPage = basename($_SERVER['PHP_SELF']);
        renderSidebar($currentPage);
    ?>
    
    <!-- Main Content -->
    <main class="content">
        <h3 class="fw-bold mb-2">Personal Information</h3>
        <p class="text-muted mb-4">Update your basic profile information and role settings</p>
        
        <!-- Loading State -->
        <div id="loadingState" class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="text-muted mt-3">Loading profile...</p>
        </div>
        
        <!-- Profile Settings Form -->
        <form id="profileForm" style="display: none;">
            <!-- Profile Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center">
                    <!-- Avatar Preview -->
                    <div id="avatarPreview" class="rounded-circle bg-secondary text-white d-flex justify-content-center align-items-center me-3 fw-bold"
                        style="width:60px;height:60px;font-size:1.5rem;">
                        JS
                    </div>
                    <div>
                        <h5 class="mb-0" id="displayUsername">Loading...</h5>
                        <small class="text-muted" id="displayEmail">Loading...</small>
                    </div>
                </div>
                <!-- Change Avatar -->
                <div>
                    <label for="avatar" class="btn btn-outline-secondary btn-sm mb-0">
                        <i class="bi bi-camera me-1"></i>Change Avatar
                    </label>
                    <input type="file" name="avatar" id="avatar" class="d-none" accept="image/*">
                </div>
            </div>
            
            <!-- Full Name (Editable) -->
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <label for="full_name" class="form-label fw-semibold">Full Name</label>
                    <input type="text" id="full_name" name="full_name" class="form-control mb-2" required>
                    <small class="text-muted">Your display name shown to students and other instructors</small>
                </div>
            </div>
            
            <!-- Email (Read-only) -->
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <label for="email" class="form-label fw-semibold">Email Address</label>
                    <div class="d-flex align-items-center mb-2">
                        <input type="email" id="email" name="email" class="form-control me-2" readonly disabled style="background-color: #f8f9fa;">
                        <span class="badge rounded-pill bg-success">
                            <i class="bi bi-check-circle me-1"></i>VERIFIED
                        </span>
                    </div>
                    <small class="text-muted">Email address cannot be changed for security reasons</small>
                </div>
            </div>
            
            <!-- Role (Read-only) -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <label for="role" class="form-label fw-semibold">Role</label>
                    <select class="form-select mb-2" id="role" name="role" disabled style="background-color: #f8f9fa;">
                        <option value="professional">Professional</option>
                        <option value="student">Student</option>
                    </select>
                    <small class="text-muted">Your role is set by administrators and cannot be changed</small>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="d-flex justify-content-end gap-2 mb-5">
                <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
                    <i class="bi bi-arrow-clockwise me-1"></i>Reset
                </button>
                <button type="submit" id="saveChanges" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Save Changes
                </button>
            </div>
            
            <!-- Danger Zone -->
            <div class="alert alert-danger border-0">
                <h6 class="fw-bold">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Danger Zone
                </h6>
                <p class="small mb-3">These actions cannot be undone. Please proceed with caution.</p>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-danger" onclick="deleteAccount()">
                        <i class="bi bi-trash me-1"></i>Delete Account
                    </button>
                </div>
            </div>
        </form>
    </main>
    
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('hide');
        }
    </script>
    <script src="../../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../db_connector/profile.js"></script>
</body>
</html>