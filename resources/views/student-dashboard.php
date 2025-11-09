<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/student-dashboard.css">
    <title>Student Dashboard</title>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container-fluid">
            <button class="btn" onclick="toggleSidebar()"><i class="bi bi-list fs-3"></i></button>
            <a href="gesture.php" class="btn btn-primary rounded-pill">
                <i class="bi bi-hand-index-thumb"></i> Gesture Practice
            </a>
        </div>
    </nav>

    <?php
        include 'components/sidebar-student.php';
        $currentPage = basename($_SERVER['PHP_SELF']);
        renderSidebar($currentPage);
    ?>

    <div class="content">
        <!-- Header -->
        <div class="text-center mb-5">
            <h2 class="fw-bold">Student Dashboard</h2>
            <p class="text-muted">Explore learning materials and practice with gesture recognition</p>
        </div>
        <!-- Stats Row -->
        <div class="row g-3 mb-5">
            <div class="col-md-3">
                <div class="p-3 stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="mb-1 text-muted">Materials Available</p>
                        <i class="bi bi-book text-primary fs-4"></i>
                    </div>
                    <h4 class="fw-bold text-primary" id="totalMaterials">0</h4>
                    <small class="text-muted">Learning resources</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="mb-1 text-muted">Videos</p>
                        <i class="bi bi-play-circle text-success fs-4"></i>
                    </div>
                    <h4 class="fw-bold text-success" id="totalVideos">0</h4>
                    <small>Video materials</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="mb-1 text-muted">Images</p>
                        <i class="bi bi-image text-danger fs-4"></i>
                    </div>
                    <h4 class="fw-bold text-danger" id="totalImages">0</h4>
                    <small>Image resources</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <p class="mb-1 text-muted">Documents</p>
                        <i class="bi bi-file-pdf text-primary fs-4"></i>
                    </div>
                    <h4 class="fw-bold text-primary" id="totalPDFs">0</h4>
                    <small>PDF documents</small>
                </div>
            </div>
        </div>
        <!-- Search + Filter -->
        <div class="row align-items-center mb-4">
            <div class="col-md-6 mb-2 mb-md-0">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchInput" class="form-control" placeholder="Search learning materials...">
                </div>
            </div>
            <div class="col-md-6 d-flex justify-content-md-end">
                <div class="btn-group" id="filterButtons">
                    <button class="btn btn-outline-primary btn-sm active" data-filter="all">All</button>
                    <button class="btn btn-outline-secondary btn-sm" data-filter="video">
                        <i class="bi bi-play-circle me-1"></i> Videos
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" data-filter="image">
                        <i class="bi bi-image me-1"></i> Images
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" data-filter="pdf">
                        <i class="bi bi-file-text me-1"></i> PDFs
                    </button>
                </div>
            </div>
        </div>
        <!-- Materials -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold">Available Materials</h5>
            <span class="badge bg-secondary" id="materialsCount">0 materials</span>
        </div>
        <!-- Loading State -->
        <div id="loadingState" class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="text-muted mt-3">Loading materials...</p>
        </div>
        <!-- Materials Grid -->
        <div class="row g-4" id="materialsContainer">
            <!-- Materials will be dynamically loaded here -->
        </div>
        <!-- Empty State -->
        <div id="emptyState" style="display: none;" class="text-center py-5">
            <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
            <h5 class="mt-3 text-muted">No materials found</h5>
            <p class="text-muted">Try adjusting your search or filter</p>
        </div>
    </div>
    <!-- View Material Modal -->
    <div class="modal fade" id="materialViewerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rounded-3 shadow-lg">
                <!-- Header -->
                <div class="modal-header border-0">
                    <div>
                        <div class="mb-2">
                            <span class="badge bg-primary me-2" id="modalType">
                                <i class="bi bi-play-circle me-1"></i> Video
                            </span>
                            <span class="badge bg-success" id="modalStatus">Public</span>
                        </div>
                        <h5 class="modal-title fw-bold" id="modalTitle">Material Title</h5>
                        <small class="text-muted" id="modalDescription">Material description</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <!-- Body -->
                <div class="modal-body">
                    <!-- Dynamic Content -->
                    <div class="mb-4" id="modalContent">
                        <!-- Content will be dynamically loaded -->
                    </div>
                    <!-- Actions -->
                    <div class="d-flex gap-2 mb-4">
                        <a id="downloadBtn" class="btn btn-outline-primary flex-grow-1" download>
                            <i class="bi bi-download me-2"></i> Download
                        </a>
                        <a id="openNewTabBtn" target="_blank" class="btn btn-outline-secondary">
                            <i class="bi bi-box-arrow-up-right me-2"></i> Open in New Tab
                        </a>
                    </div>
                    <!-- Metadata -->
                    <div class="border-top pt-3">
                        <div class="row text-muted small mb-2">
                            <div class="col-md-6 mb-2">
                                <i class="bi bi-clock me-1"></i> <span id="modalDate">Date</span>
                            </div>
                            <div class="col-md-6 mb-2">
                                <i class="bi bi-person me-1"></i> <span id="modalAuthor">Author</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('hide');
        }
    </script>
    <script src="../../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../db_connector/student.js"></script>
    <script src="../../db_connector/profile.js"></script>
    <script src="../../db_connector/sidebar.js"></script>
</body>
</html>