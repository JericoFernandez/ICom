<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/settings-privacy.scss">
    <title>Privacy & Security</title>
</head>
<body>
    <!-- Top Navbar for Mobile -->
    <nav class="navbar navbar-light bg-white border-bottom d-lg-none">
        <div class="container-fluid">
            <button class="btn" onclick="toggleSidebar()"><i class="bi bi-list fs-3"></i></button>
            <span class="fw-bold">Privacy & Security</span>
        </div>
    </nav>

    <?php
        include 'components/sidebar.php';
        $currentPage = basename($_SERVER['PHP_SELF']);
        renderSidebar($currentPage);
    ?>

    <!-- Main Content -->
    <main class="content">
    
        <h3 class="fw-bold mb-4">Privacy & Security</h3>
        <p class="text-muted mb-4">Manage your privacy settings and account security</p>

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

    </main>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('hide');
        }
    </script>
    <script src="../../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>