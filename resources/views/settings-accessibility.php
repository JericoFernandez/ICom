<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/settings-accessibility.scss">
    <title>Accessibility</title>
</head>
<body>
    <!-- Top Navbar for Mobile -->
    <nav class="navbar navbar-light bg-white border-bottom d-lg-none">
        <div class="container-fluid">
            <button class="btn" onclick="toggleSidebar()"><i class="bi bi-list fs-3"></i></button>
            <span class="fw-bold">Accessibility</span>
        </div>
    </nav>

    <?php
        include 'components/sidebar.php';
        $currentPage = basename($_SERVER['PHP_SELF']);
        renderSidebar($currentPage);
    ?>

    <!-- Main Content -->
        <main class="content">
            <div class="flex-grow-1">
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