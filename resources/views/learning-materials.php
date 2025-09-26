<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/learning-material.scss">
    <title>Learning Materials</title>
</head>
<body>
    <!-- Top Navbar for Mobile -->
    <nav class="navbar navbar-light bg-white border-bottom d-lg-none">
        <div class="container-fluid">
            <button class="btn" onclick="toggleSidebar()"><i class="bi bi-list fs-3"></i></button>
            <span class="fw-bold">Professor Dashboard</span>
        </div>
    </nav>

    <?php
        include 'components/sidebar.php';
        $currentPage = basename($_SERVER['PHP_SELF']);
        renderSidebar($currentPage);
    ?>

    <!-- Main Content -->
    <main class="content">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h2 class="fw-bold mb-2">Learning Materials</h2>
                <p class="text-muted mb-0">
                    Manage your accessible learning materials with advanced analytics and optimization features for </br> sign language education.
                </p>
            </div>
            <button class="btn btn-primary"><i class="bi bi-upload me-2"></i> Publish Material</button>
        </div>

        <!-- Search & Filters Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body d-flex flex-wrap gap-3 align-items-end">

                <!-- Search Input with Button -->
                <div class="flex-grow-1 d-flex align-items-center">
                    <input type="text" id="searchMaterial" class="form-control me-2" placeholder="Search by title or type">
                    <button class="btn btn-primary" type="button" id="searchBtn">
                        Search
                    </button>
                </div>

                <!-- Filter Tabs -->
                <div class="flex-grow-1">
                    <ul class="nav filter-tabs d-flex flex-row flex-wrap gap-2 justify-content-center">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" data-filter="all">All (12)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-filter="videos">Videos (5)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-filter="images">Images (3)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-filter="pdfs">PDFs (4)</a>
                        </li>
                    </ul>
                </div>

                <!-- Mobile/Desktop Burger Button -->
                <div class="d-flex align-items-end">
                    <button class="btn btn-outline-secondary">
                        <i class="bi bi-list"></i>
                    </button>
                </div>

            </div>
        </div>

        <!-- Recently Added Section -->
        <div class="mb-4">
            <h5 class="fw-bold mb-3">Recently Added</h5>
            <div class="row">

                <?php include 'components/material-cards.php'; ?>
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