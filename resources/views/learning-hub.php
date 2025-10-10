<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/learning-hub.scss">
    <title>Learning Hub</title>
</head>
<body>
    <!-- Top Navbar for Mobile -->
    <nav class="navbar navbar-light bg-white border-bottom d-lg-none">
        <div class="container-fluid">
            <button class="btn" onclick="toggleSidebar()"><i class="bi bi-list fs-3"></i></button>
            <span class="fw-bold">Learning Hub</span>
        </div>
    </nav>

    <?php
        include 'components/sidebar.php';
        $currentPage = basename($_SERVER['PHP_SELF']);
        renderSidebar($currentPage);
    ?>

    <!-- Main Content -->
    <main class="content">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold">Learning Hub</h3>
            <button class="btn btn-primary text-white"><i class="bi bi-play-circle me-1"></i> Start Practice</button>
        </div>
        <p class="text-muted">Access videos, images, PDFs and practice sign language.</p>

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

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card material-card">
                        <div class="material-thumbnail" style="background-image: url('https://via.placeholder.com/300x200/4A90E2/ffffff?text=Sign+Language+Basics')">
                            <span class="published-badge">Published</span>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title fw-bold mb-2">Introduction to Sign Language</h6>
                            <div class="d-flex align-items-center mb-3 text-muted small">
                                <i class="bi bi-play-circle me-1"></i><span class="me-2">Video</span>
                                <i class="bi bi-clock me-1"></i><span class="me-2">12 min</span>
                                <i class="bi bi-calendar3 me-1"></i><span>2 days ago</span>
                            </div>
                            <div class="row text-center mb-3">
                                <div class="col-4"><div class="stat-number">125</div><div class="stat-label">Views</div></div>
                                <div class="col-4"><div class="stat-number">78%</div><div class="stat-label">Completion</div></div>
                                <div class="col-4"><div class="stat-number">4.8</div><div class="stat-label">Rating</div></div>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-edit flex-grow-1" onclick='openViewModal("mat001", {title: "Introduction to Sign Language", type: "video", description: "A comprehensive introduction to basic sign language gestures and fundamentals for beginners.", tags: "beginner, basics, introduction", isPublic: true, fileName: "intro-sign-language.mp4", thumbnail: "https://via.placeholder.com/300x200/4A90E2/ffffff?text=Sign+Language+Basics", fileUrl: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4"})'>
                                    <i class="bi bi-eye me-1"></i> View
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card material-card">
                        <div class="material-thumbnail" style="background-image: url('https://via.placeholder.com/300x200/E74C3C/ffffff?text=Alphabet+Guide')">
                            <span class="published-badge">Published</span>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title fw-bold mb-2">Sign Language Alphabet</h6>
                            <div class="d-flex align-items-center mb-3 text-muted small">
                                <i class="bi bi-file-earmark-pdf me-1"></i><span class="me-2">PDF</span>
                                <i class="bi bi-file-text me-1"></i><span class="me-2">8 pages</span>
                                <i class="bi bi-calendar3 me-1"></i><span>1 week ago</span>
                            </div>
                            <div class="row text-center mb-3">
                                <div class="col-4"><div class="stat-number">89</div><div class="stat-label">Views</div></div>
                                <div class="col-4"><div class="stat-number">92%</div><div class="stat-label">Completion</div></div>
                                <div class="col-4"><div class="stat-number">4.5</div><div class="stat-label">Rating</div></div>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-edit flex-grow-1" onclick='openViewModal("mat002", {title: "Sign Language Alphabet", type: "pdf", description: "Complete visual guide to the sign language alphabet with detailed illustrations and practice exercises.", tags: "alphabet, letters, reference", isPublic: true, fileName: "sign-alphabet-guide.pdf", thumbnail: "https://via.placeholder.com/300x200/E74C3C/ffffff?text=Alphabet+Guide", fileUrl: "https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf"})'>
                                    <i class="bi bi-eye me-1"></i> View
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card material-card">
                        <div class="material-thumbnail" style="background-image: url('https://via.placeholder.com/300x200/27AE60/ffffff?text=Common+Phrases')">
                            <span class="published-badge">Published</span>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title fw-bold mb-2">Everyday Phrases & Expressions</h6>
                            <div class="d-flex align-items-center mb-3 text-muted small">
                                <i class="bi bi-play-circle me-1"></i><span class="me-2">Video</span>
                                <i class="bi bi-clock me-1"></i><span class="me-2">20 min</span>
                                <i class="bi bi-calendar3 me-1"></i><span>3 days ago</span>
                            </div>
                            <div class="row text-center mb-3">
                                <div class="col-4"><div class="stat-number">156</div><div class="stat-label">Views</div></div>
                                <div class="col-4"><div class="stat-number">65%</div><div class="stat-label">Completion</div></div>
                                <div class="col-4"><div class="stat-number">4.7</div><div class="stat-label">Rating</div></div>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-edit flex-grow-1" onclick='openViewModal("mat003", {title: "Everyday Phrases & Expressions", type: "video", description: "Learn common phrases and expressions used in daily conversations with clear demonstrations and practice segments.", tags: "phrases, conversation, intermediate", isPublic: true, fileName: "everyday-phrases.mp4", thumbnail: "https://via.placeholder.com/300x200/27AE60/ffffff?text=Common+Phrases", fileUrl: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4"})'>
                                    <i class="bi bi-eye me-1"></i> View
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- View Material Modal -->
    <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="viewModalLabel">
                        <i class="bi bi-eye me-2"></i><span id="viewMaterialTitle">Material Title</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Preview Section -->
                        <div class="col-lg-8">
                            <div id="materialPreview" class="material-preview mb-3">
                                <i class="bi bi-file-earmark text-secondary" style="font-size: 3rem;"></i>
                            </div>
                            <div class="mb-3">
                                <h6 class="fw-bold mb-2">Description</h6>
                                <p id="viewMaterialDescription" class="text-muted"></p>
                            </div>
                        </div>

                        <!-- Info Section -->
                        <div class="col-lg-4">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3">Material Information</h6>
                                    
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">Type</small>
                                        <span id="viewMaterialType" class="badge bg-primary"></span>
                                    </div>

                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">File Name</small>
                                        <span id="viewFileName" class="fw-semibold"></span>
                                    </div>

                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">Tags</small>
                                        <div id="viewMaterialTags"></div>
                                    </div>

                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">Visibility</small>
                                        <span id="viewMaterialVisibility"></span>
                                    </div>

                                    <hr>

                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary" id="downloadBtn">
                                            <i class="bi bi-download me-2"></i>Download
                                        </button>
                                        <button class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                            Close
                                        </button>
                                    </div>
                                </div>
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

        // Open View Modal with Material Data
        function openViewModal(materialId, materialData) {
            // Set title
            document.getElementById('viewMaterialTitle').textContent = materialData.title;
            
            // Set description
            document.getElementById('viewMaterialDescription').textContent = materialData.description || 'No description available.';
            
            // Set type
            const typeBadge = document.getElementById('viewMaterialType');
            typeBadge.textContent = materialData.type.toUpperCase();
            typeBadge.className = 'badge bg-primary';
            
            // Set file name
            document.getElementById('viewFileName').textContent = materialData.fileName;
            
            // Set tags
            const tagsContainer = document.getElementById('viewMaterialTags');
            tagsContainer.innerHTML = '';
            if (materialData.tags) {
                const tags = materialData.tags.split(',').map(tag => tag.trim());
                tags.forEach(tag => {
                    const tagBadge = document.createElement('span');
                    tagBadge.className = 'badge bg-secondary me-1 mb-1';
                    tagBadge.textContent = tag;
                    tagsContainer.appendChild(tagBadge);
                });
            }
            
            // Set visibility
            document.getElementById('viewMaterialVisibility').innerHTML = materialData.isPublic 
                ? '<span class="badge bg-success">Public</span>' 
                : '<span class="badge bg-warning">Private</span>';
            
            // Update preview based on material type
            const previewContainer = document.getElementById('materialPreview');
            previewContainer.innerHTML = '';
            
            if (materialData.type === 'video' && materialData.fileUrl) {
                const video = document.createElement('video');
                video.controls = true;
                video.style.width = '100%';
                video.style.height = '100%';
                video.style.maxHeight = '500px';
                video.style.objectFit = 'contain';
                video.src = materialData.fileUrl;
                previewContainer.appendChild(video);
            } else if (materialData.type === 'image') {
                const img = document.createElement('img');
                img.style.width = '100%';
                img.style.height = '100%';
                img.style.maxHeight = '500px';
                img.style.objectFit = 'contain';
                img.src = materialData.thumbnail || materialData.fileUrl;
                previewContainer.appendChild(img);
            } else if (materialData.type === 'pdf' && materialData.fileUrl) {
                const iframe = document.createElement('iframe');
                iframe.src = materialData.fileUrl;
                iframe.style.width = '100%';
                iframe.style.height = '500px';
                iframe.style.border = 'none';
                previewContainer.appendChild(iframe);
            } else {
                const icon = document.createElement('i');
                icon.className = 'bi bi-file-earmark text-secondary';
                icon.style.fontSize = '4rem';
                previewContainer.appendChild(icon);
            }

            // Set download button
            const downloadBtn = document.getElementById('downloadBtn');
            if (materialData.fileUrl) {
                downloadBtn.onclick = function() {
                    window.open(materialData.fileUrl, '_blank');
                };
            } else {
                downloadBtn.disabled = true;
            }
            
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('viewModal'));
            modal.show();
        }
    </script>
    <script src="../../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>