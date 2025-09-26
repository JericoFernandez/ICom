<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/help-support.scss">
    <title>Help & Support</title>
</head>
<body>
    <!-- Top Navbar for Mobile -->
    <nav class="navbar navbar-light bg-white border-bottom d-lg-none">
        <div class="container-fluid">
            <button class="btn" onclick="toggleSidebar()"><i class="bi bi-list fs-3"></i></button>
            <span class="fw-bold">Help & Support</span>
        </div>
    </nav>

    <?php
        include 'components/sidebar.php';
        $currentPage = basename($_SERVER['PHP_SELF']);
        renderSidebar($currentPage);
    ?>

    <!-- Main Content -->
    <main class="content">
        <div class="container py-4">
            <div class=" mb-4">
                <h2 class="fw-bold">How can we help you?</h2>
                <p class="text-muted">Find answers, get support, and learn how to make the most of SignLearn Pro</p>
            </div>
            <div class="card shadow-sm border-0 mb-5">
                <div class="card-body text-center">
                    <h4 class="fw-bold mb-2">Search for answers</h4>
                    <p class="text-muted mb-4">Get instant help by searching our knowledge base</p>
                    <div class="d-flex justify-content-center mb-3">
                        <div class="input-group" style="max-width: 500px;">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control border-start-0" placeholder="Search for help articles, tutorials, or features...">
                        </div>
                    </div>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <span class="badge rounded-pill text-bg-light px-3 py-2">Video Upload</span>
                        <span class="badge rounded-pill text-bg-light px-3 py-2">Captions</span>
                        <span class="badge rounded-pill text-bg-light px-3 py-2">Accessibility</span>
                        <span class="badge rounded-pill text-bg-light px-3 py-2">Student Management</span>
                        <span class="badge rounded-pill text-bg-light px-3 py-2">Account Settings</span>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="bi bi-journal-bookmark fs-4 text-primary mb-3"></i>
                            <h6 class="fw-bold">Getting Started</h6>
                            <p class="text-muted small">Learn the basics of using Icom Pro for teaching and content creation</p>
                            <ul class="list-unstyled small">
                                <li><a href="#" class="text-decoration-none text-primary">Platform Setup Guide</a></li>
                                <li><a href="#" class="text-decoration-none text-primary">Creating Your First Lesson</a></li>
                                <li><a href="#" class="text-decoration-none text-primary">Dashboard Overview</a></li>
                                <li><a href="#" class="text-decoration-none text-primary">Setting Up Your Profile</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="bi bi-people fs-4 text-primary mb-3"></i>
                            <h6 class="fw-bold">Student Management</h6>
                            <p class="text-muted small">Learn the basics of using Icom Pro for teaching and content creation</p>
                            <ul class="list-unstyled small">
                                <li><a href="#" class="text-decoration-none text-primary">Platform Setup Guide</a></li>
                                <li><a href="#" class="text-decoration-none text-primary">Creating Your First Lesson</a></li>
                                <li><a href="#" class="text-decoration-none text-primary">Dashboard Overview</a></li>
                                <li><a href="#" class="text-decoration-none text-primary">Setting Up Your Profile</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="bi bi-camera-video fs-4 text-primary mb-3"></i>
                            <h6 class="fw-bold">Video Upload & Management</h6>
                            <p class="text-muted small">Learn the basics of using Icom Pro for teaching and content creation</p>
                            <ul class="list-unstyled small">
                                <li><a href="#" class="text-decoration-none text-primary">Platform Setup Guide</a></li>
                                <li><a href="#" class="text-decoration-none text-primary">Creating Your First Lesson</a></li>
                                <li><a href="#" class="text-decoration-none text-primary">Dashboard Overview</a></li>
                                <li><a href="#" class="text-decoration-none text-primary">Setting Up Your Profile</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <i class="bi bi-gear fs-4 text-primary mb-3"></i>
                            <h6 class="fw-bold">Account Settings</h6>
                            <p class="text-muted small">Manage your account preferences, privacy settings, and notifications</p>
                            <ul class="list-unstyled small">
                                <li><a href="#" class="text-decoration-none text-primary">Updating Personal Information</a></li>
                                <li><a href="#" class="text-decoration-none text-primary">Changing Your Password</a></li>
                                <li><a href="#" class="text-decoration-none text-primary">Notification Preferences</a></li>
                                <li><a href="#" class="text-decoration-none text-primary">Privacy & Security Settings</a></li>
                            </ul>
                        </div>
                    </div>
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