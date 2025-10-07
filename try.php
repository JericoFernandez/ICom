<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="resources/css/learning-material.css">
    <title>Learning Materials</title>
    <style>
        .modal-content {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .modal-header {
            border-bottom: 1px solid #e5e7eb;
            padding: 1.25rem 1.5rem;
            background: #fff;
        }
        .modal-title {
            color: #374151;
            font-size: 1.125rem;
        }
        .modal-body {
            padding: 1.5rem;
            background: #fff;
        }
        .modal-footer {
            border-top: 1px solid #e5e7eb;
            padding: 1rem 1.5rem;
            background: #f9fafb;
        }
        .form-label {
            color: #374151;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }
        .form-control, .form-select {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 0.625rem 0.875rem;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        .form-control:focus, .form-select:focus {
            border-color: #1976d2;
            box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.1);
        }
        .form-text {
            color: #6b7280;
            font-size: 0.8rem;
        }
        .form-check-input:checked {
            background-color: #1976d2;
            border-color: #1976d2;
        }
        .form-check-label {
            color: #374151;
            font-size: 0.9rem;
        }
        .btn-close:focus {
            box-shadow: none;
        }
        .modal-footer .btn {
            border-radius: 8px;
            padding: 0.625rem 1.25rem;
            font-weight: 500;
            font-size: 0.9rem;
        }
        .modal-footer .btn-primary {
            background: #1976d2;
            border: none;
        }
        .modal-footer .btn-primary:hover {
            background: #1565c0;
        }
        .modal-footer .btn-secondary {
            background: #6b7280;
            border: none;
        }
        .modal-footer .btn-secondary:hover {
            background: #4b5563;
        }
        .modal-footer .btn-danger {
            background: #dc2626;
            border: none;
        }
        .modal-footer .btn-danger:hover {
            background: #b91c1c;
        }
        .alert-info {
            background: #e0f2fe;
            border: 1px solid #bae6fd;
            color: #0284c7;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }
        .text-danger {
            color: #dc2626;
        }
        textarea.form-control {
            resize: vertical;
        }
        .modal-backdrop {
            background-color: rgba(0, 0, 0, 0.5);
        }
        .file-preview {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            overflow: hidden;
            background: #f9fafb;
            margin-bottom: 1rem;
        }
        .file-preview img {
            width: 100%;
            height: auto;
            max-height: 300px;
            object-fit: contain;
            display: block;
        }
        .file-preview video {
            width: 100%;
            height: auto;
            max-height: 300px;
            display: block;
        }
        .pdf-preview {
            padding: 2rem;
            text-align: center;
            background: #f3f4f6;
            min-height: 150px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .pdf-preview i {
            font-size: 3rem;
            color: #dc2626;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-light bg-white border-bottom d-lg-none">
        <div class="container-fluid">
            <button class="btn" onclick="toggleSidebar()"><i class="bi bi-list fs-3"></i></button>
            <span class="fw-bold">Professor Dashboard</span>
        </div>
    </nav>

    <?php
        include 'resources/views/components/sidebar.php';
        $currentPage = basename($_SERVER['PHP_SELF']);
        renderSidebar($currentPage);
    ?>

    <main class="content">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h2 class="fw-bold mb-2">Learning Materials</h2>
                <p class="text-muted mb-0">
                    Manage your accessible learning materials with advanced analytics and optimization features for </br> sign language education.
                </p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#publishModal">
                <i class="bi bi-upload me-2"></i> Publish Material
            </button>
        </div>

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body d-flex flex-wrap gap-3 align-items-end">
                <div class="flex-grow-1 d-flex align-items-center">
                    <input type="text" id="searchMaterial" class="form-control me-2" placeholder="Search by title or type">
                    <button class="btn btn-primary" type="button" id="searchBtn">Search</button>
                </div>
                <div class="flex-grow-1">
                    <ul class="nav filter-tabs d-flex flex-row flex-wrap gap-2 justify-content-center">
                        <li class="nav-item"><a class="nav-link active" href="#" data-filter="all">All (12)</a></li>
                        <li class="nav-item"><a class="nav-link" href="#" data-filter="videos">Videos (5)</a></li>
                        <li class="nav-item"><a class="nav-link" href="#" data-filter="images">Images (3)</a></li>
                        <li class="nav-item"><a class="nav-link" href="#" data-filter="pdfs">PDFs (4)</a></li>
                    </ul>
                </div>
                <div class="d-flex align-items-end">
                    <button class="btn btn-outline-secondary"><i class="bi bi-list"></i></button>
                </div>
            </div>
        </div>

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
                                <button class="btn btn-edit flex-grow-1" onclick='openEditModal("mat001", {title: "Introduction to Sign Language", type: "video", description: "A comprehensive introduction to basic sign language gestures and fundamentals for beginners.", tags: "beginner, basics, introduction", isPublic: true, fileName: "intro-sign-language.mp4", thumbnail: "https://via.placeholder.com/300x200/4A90E2/ffffff?text=Sign+Language+Basics", fileUrl: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4"})'>
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </button>
                                <button class="btn btn-outline-secondary"><i class="bi bi-files"></i></button>
                                <button class="btn btn-outline-secondary"><i class="bi bi-share"></i></button>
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
                                <button class="btn btn-edit flex-grow-1" onclick='openEditModal("mat002", {title: "Sign Language Alphabet", type: "pdf", description: "Complete visual guide to the sign language alphabet with detailed illustrations and practice exercises.", tags: "alphabet, letters, reference", isPublic: true, fileName: "sign-alphabet-guide.pdf", thumbnail: "https://via.placeholder.com/300x200/E74C3C/ffffff?text=Alphabet+Guide"})'>
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </button>
                                <button class="btn btn-outline-secondary"><i class="bi bi-files"></i></button>
                                <button class="btn btn-outline-secondary"><i class="bi bi-share"></i></button>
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
                                <button class="btn btn-edit flex-grow-1" onclick='openEditModal("mat003", {title: "Everyday Phrases & Expressions", type: "video", description: "Learn common phrases and expressions used in daily conversations with clear demonstrations and practice segments.", tags: "phrases, conversation, intermediate", isPublic: true, fileName: "everyday-phrases.mp4", thumbnail: "https://via.placeholder.com/300x200/27AE60/ffffff?text=Common+Phrases", fileUrl: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4"})'>
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </button>
                                <button class="btn btn-outline-secondary"><i class="bi bi-files"></i></button>
                                <button class="btn btn-outline-secondary"><i class="bi bi-share"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card material-card">
                        <div class="material-thumbnail" style="background-image: url('https://via.placeholder.com/300x200/9B59B6/ffffff?text=Numbers')">
                            <span class="published-badge">Published</span>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title fw-bold mb-2">Numbers 1-100 in Sign Language</h6>
                            <div class="d-flex align-items-center mb-3 text-muted small">
                                <i class="bi bi-image me-1"></i><span class="me-2">Image</span>
                                <i class="bi bi-file-text me-1"></i><span class="me-2">1 file</span>
                                <i class="bi bi-calendar3 me-1"></i><span>5 days ago</span>
                            </div>
                            <div class="row text-center mb-3">
                                <div class="col-4"><div class="stat-number">203</div><div class="stat-label">Views</div></div>
                                <div class="col-4"><div class="stat-number">88%</div><div class="stat-label">Completion</div></div>
                                <div class="col-4"><div class="stat-number">4.9</div><div class="stat-label">Rating</div></div>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-edit flex-grow-1" onclick='openEditModal("mat004", {title: "Numbers 1-100 in Sign Language", type: "image", description: "Comprehensive visual chart showing proper hand positions for signing numbers from 1 to 100.", tags: "numbers, counting, reference", isPublic: true, fileName: "numbers-chart.jpg", thumbnail: "https://via.placeholder.com/300x200/9B59B6/ffffff?text=Numbers"})'>
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </button>
                                <button class="btn btn-outline-secondary"><i class="bi bi-files"></i></button>
                                <button class="btn btn-outline-secondary"><i class="bi bi-share"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card material-card">
                        <div class="material-thumbnail" style="background-image: url('https://via.placeholder.com/300x200/F39C12/ffffff?text=Advanced+Gestures')">
                            <span class="published-badge">Published</span>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title fw-bold mb-2">Advanced Gesture Techniques</h6>
                            <div class="d-flex align-items-center mb-3 text-muted small">
                                <i class="bi bi-play-circle me-1"></i><span class="me-2">Video</span>
                                <i class="bi bi-clock me-1"></i><span class="me-2">15 min</span>
                                <i class="bi bi-calendar3 me-1"></i><span>1 week ago</span>
                            </div>
                            <div class="row text-center mb-3">
                                <div class="col-4"><div class="stat-number">60</div><div class="stat-label">Views</div></div>
                                <div class="col-4"><div class="stat-number">50%</div><div class="stat-label">Completion</div></div>
                                <div class="col-4"><div class="stat-number">4.2</div><div class="stat-label">Rating</div></div>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-edit flex-grow-1" onclick='openEditModal("mat005", {title: "Advanced Gesture Techniques", type: "video", description: "Master complex gestures and advanced signing techniques for fluent communication.", tags: "advanced, techniques, fluency", isPublic: true, fileName: "advanced-gestures.mp4", thumbnail: "https://via.placeholder.com/300x200/F39C12/ffffff?text=Advanced+Gestures", fileUrl: "https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4"})'>
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </button>
                                <button class="btn btn-outline-secondary"><i class="bi bi-files"></i></button>
                                <button class="btn btn-outline-secondary"><i class="bi bi-share"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card material-card">
                        <div class="material-thumbnail" style="background-image: url('https://via.placeholder.com/300x200/1ABC9C/ffffff?text=Grammar+Rules')">
                            <span class="published-badge">Published</span>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title fw-bold mb-2">Sign Language Grammar Basics</h6>
                            <div class="d-flex align-items-center mb-3 text-muted small">
                                <i class="bi bi-file-earmark-pdf me-1"></i><span class="me-2">PDF</span>
                                <i class="bi bi-file-text me-1"></i><span class="me-2">12 pages</span>
                                <i class="bi bi-calendar3 me-1"></i><span>2 weeks ago</span>
                            </div>
                            <div class="row text-center mb-3">
                                <div class="col-4"><div class="stat-number">142</div><div class="stat-label">Views</div></div>
                                <div class="col-4"><div class="stat-number">73%</div><div class="stat-label">Completion</div></div>
                                <div class="col-4"><div class="stat-number">4.6</div><div class="stat-label">Rating</div></div>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-edit flex-grow-1" onclick='openEditModal("mat006", {title: "Sign Language Grammar Basics", type: "pdf", description: "Essential grammar rules and sentence structure principles for sign language communication.", tags: "grammar, structure, rules", isPublic: false, fileName: "grammar-basics.pdf", thumbnail: "https://via.placeholder.com/300x200/1ABC9C/ffffff?text=Grammar+Rules"})'>
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </button>
                                <button class="btn btn-outline-secondary"><i class="bi bi-files"></i></button>
                                <button class="btn btn-outline-secondary"><i class="bi bi-share"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="publishModal" tabindex="-1" aria-labelledby="publishModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="publishModalLabel">
                        <i class="bi bi-upload me-2"></i>Publish Learning Material
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="publishMaterialForm">
                        <div class="mb-3">
                            <label for="materialTitle" class="form-label fw-semibold">Material Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="materialTitle" placeholder="Enter material title" required>
                        </div>
                        <div class="mb-3">
                            <label for="materialType" class="form-label fw-semibold">Material Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="materialType" required>
                                <option value="">Select type</option>
                                <option value="video">Video</option>
                                <option value="image">Image</option>
                                <option value="pdf">PDF Document</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="materialDescription" class="form-label fw-semibold">Description</label>
                            <textarea class="form-control" id="materialDescription" rows="3" placeholder="Enter material description"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="materialFile" class="form-label fw-semibold">Upload File <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" id="materialFile" required>
                            <div class="form-text">Supported formats: MP4, MOV (videos), JPG, PNG (images), PDF (documents)</div>
                        </div>
                        <div class="mb-3">
                            <label for="materialThumbnail" class="form-label fw-semibold">Thumbnail (Optional)</label>
                            <input type="file" class="form-control" id="materialThumbnail" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label for="materialTags" class="form-label fw-semibold">Tags</label>
                            <input type="text" class="form-control" id="materialTags" placeholder="Enter tags separated by commas">
                            <div class="form-text">e.g., beginner, basic signs, lesson 1</div>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="makePublic">
                            <label class="form-check-label" for="makePublic">Make this material publicly accessible</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="publishMaterial()">
                        <i class="bi bi-upload me-2"></i>Publish Material
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="editModalLabel">
                        <i class="bi bi-pencil me-2"></i>Edit Learning Material
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editMaterialForm">
                        <input type="hidden" id="editMaterialId">
                        <div class="mb-3">
                            <label for="editMaterialTitle" class="form-label fw-semibold">Material Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="editMaterialTitle" required>
                        </div>
                        <div class="mb-3">
                            <label for="editMaterialType" class="form-label fw-semibold">Material Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="editMaterialType" required>
                                <option value="">Select type</option>
                                <option value="video">Video</option>
                                <option value="image">Image</option>
                                <option value="pdf">PDF Document</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="editMaterialDescription" class="form-label fw-semibold">Description</label>
                            <textarea class="form-control" id="editMaterialDescription" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Current File Preview</label>
                            <div id="currentFilePreview"></div>
                            <div class="alert alert-info d-flex align-items-center">
                                <i class="bi bi-file-earmark me-2"></i>
                                <span id="currentFileName">filename.pdf</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="editMaterialFile" class="form-label fw-semibold">Replace File (Optional)</label>
                            <input type="file" class="form-control" id="editMaterialFile">
                            <div class="form-text">Leave empty to keep current file</div>
                        </div>
                        <div class="mb-3">
                            <label for="editMaterialThumbnail" class="form-label fw-semibold">Update Thumbnail (Optional)</label>
                            <input type="file" class="form-control" id="editMaterialThumbnail" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label for="editMaterialTags" class="form-label fw-semibold">Tags</label>
                            <input type="text" class="form-control" id="editMaterialTags" placeholder="Enter tags separated by commas">
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="editMakePublic">
                            <label class="form-check-label" for="editMakePublic">Make this material publicly accessible</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger me-auto" onclick="deleteMaterial()">
                        <i class="bi bi-trash me-2"></i>Delete Material
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="updateMaterial()">
                        <i class="bi bi-check-lg me-2"></i>Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            if (sidebar) sidebar.classList.toggle('hide');
        }

        function publishMaterial() {
            const form = document.getElementById('publishMaterialForm');
            if (form.checkValidity()) {
                alert('Material published successfully!');
                const modal = bootstrap.Modal.getInstance(document.getElementById('publishModal'));
                modal.hide();
                form.reset();
            } else {
                form.reportValidity();
            }
        }

        function updateMaterial() {
            const form = document.getElementById('editMaterialForm');
            if (form.checkValidity()) {
                alert('Material updated successfully!');
                const modal = bootstrap.Modal.getInstance(document.getElementById('editModal'));
                modal.hide();
            } else {
                form.reportValidity();
            }
        }

        function deleteMaterial() {
            if (confirm('Are you sure you want to delete this material? This action cannot be undone.')) {
                alert('Material deleted successfully!');
                const modal = bootstrap.Modal.getInstance(document.getElementById('editModal'));
                modal.hide();
            }
        }

        function openEditModal(materialId, materialData) {
            document.getElementById('editMaterialId').value = materialId;
            document.getElementById('editMaterialTitle').value = materialData.title;
            document.getElementById('editMaterialType').value = materialData.type;
            document.getElementById('editMaterialDescription').value = materialData.description;
            document.getElementById('editMaterialTags').value = materialData.tags;
            document.getElementById('editMakePublic').checked = materialData.isPublic;
            document.getElementById('currentFileName').textContent = materialData.fileName;
            
            const previewContainer = document.getElementById('currentFilePreview');
            previewContainer.innerHTML = '';
            
            if (materialData.type === 'video' && materialData.fileUrl) {
                previewContainer.innerHTML = `
                    <div class="file-preview">
                        <video controls>
                            <source src="${materialData.fileUrl}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                `;
            } else if (materialData.type === 'image' && materialData.thumbnail) {
                previewContainer.innerHTML = `
                    <div class="file-preview">
                        <img src="${materialData.thumbnail}" alt="${materialData.title}">
                    </div>
                `;
            } else if (materialData.type === 'pdf' && materialData.thumbnail) {
                previewContainer.innerHTML = `
                    <div class="file-preview">
                        <img src="${materialData.thumbnail}" alt="${materialData.title}">
                    </div>
                `;
            } else if (materialData.type === 'pdf') {
                previewContainer.innerHTML = `
                    <div class="file-preview pdf-preview">
                        <i class="bi bi-file-earmark-pdf"></i>
                        <p class="mt-2 mb-0 text-muted">PDF Document</p>
                    </div>
                `;
            }
            
            const modal = new bootstrap.Modal(document.getElementById('editModal'));
            modal.show();
        }
    </script>
    <script src="node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>