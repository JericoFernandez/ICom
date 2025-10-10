<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/learning-material.css">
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
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#publishModal">
                <i class="bi bi-upload me-2"></i> Publish Material
            </button>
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

    <!-- Publish Material Modal -->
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
                    <form id="publishMaterialForm" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="materialTitle" class="form-label fw-semibold">
                                Material Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="materialTitle" name="title" placeholder="Enter material title" required>
                        </div>

                        <div class="mb-3">
                            <label for="materialType" class="form-label fw-semibold">
                                Material Type <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="materialType" name="file_type" required>
                                <option value="">Select type</option>
                                <option value="video">Video</option>
                                <option value="image">Image</option>
                                <option value="pdf">PDF Document</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="materialDescription" class="form-label fw-semibold">Description</label>
                            <textarea class="form-control" id="materialDescription" name="description" rows="3" placeholder="Enter material description"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="materialFile" class="form-label fw-semibold">
                                Upload File <span class="text-danger">*</span>
                            </label>
                            <input type="file" class="form-control" id="materialFile" name="file" required>
                            <div class="form-text">
                                Supported formats: MP4, MOV (videos), JPG, PNG (images), PDF (documents)
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="materialThumbnail" class="form-label fw-semibold">
                                Thumbnail (Optional)
                            </label>
                            <input type="file" class="form-control" id="materialThumbnail" name="thumbnail" accept="image/*">
                        </div>

                        <div class="mb-3">
                            <label for="materialTags" class="form-label fw-semibold">Tags</label>
                            <input type="text" class="form-control" id="materialTags" name="tags" placeholder="Enter tags separated by commas">
                            <div class="form-text">e.g., beginner, basic signs, lesson 1</div>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="makePublic" name="is_public" checked>
                            <label class="form-check-label" for="makePublic">
                                Make this material publicly accessible
                            </label>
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

    <!-- Edit Material Modal -->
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
                    <form id="editMaterialForm" enctype="multipart/form-data">
                        <input type="hidden" id="editMaterialId" name="material_id">
                        
                        <div class="mb-3">
                            <label for="editMaterialTitle" class="form-label fw-semibold">
                                Material Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="editMaterialTitle" name="title" required>
                        </div>

                        <div class="mb-3">
                            <label for="editMaterialType" class="form-label fw-semibold">
                                Material Type <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="editMaterialType" name="file_type" required>
                                <option value="">Select type</option>
                                <option value="video">Video</option>
                                <option value="image">Image</option>
                                <option value="pdf">PDF Document</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="editMaterialDescription" class="form-label fw-semibold">Description</label>
                            <textarea class="form-control" id="editMaterialDescription" name="description" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Current Material Preview</label>
                            <div class="border rounded" style="background: #f9fafb; padding: 1rem;">
                                <div id="materialPreview" class="material-preview">
                                    <i class="bi bi-file-earmark text-secondary" style="font-size: 3rem;"></i>
                                </div>
                                <div class="mt-2 text-center">
                                    <small class="text-muted">
                                        <i class="bi bi-file-earmark me-1"></i>
                                        <span id="currentFileName">filename.pdf</span>
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="editMaterialFile" class="form-label fw-semibold">
                                Replace File (Optional)
                            </label>
                            <input type="file" class="form-control" id="editMaterialFile" name="file">
                            <div class="form-text">Leave empty to keep current file</div>
                        </div>

                        <div class="mb-3">
                            <label for="editMaterialThumbnail" class="form-label fw-semibold">
                                Update Thumbnail (Optional)
                            </label>
                            <input type="file" class="form-control" id="editMaterialThumbnail" name="thumbnail" accept="image/*">
                        </div>

                        <div class="mb-3">
                            <label for="editMaterialTags" class="form-label fw-semibold">Tags</label>
                            <input type="text" class="form-control" id="editMaterialTags" name="tags" placeholder="Enter tags separated by commas">
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="editMakePublic" name="is_public">
                            <label class="form-check-label" for="editMakePublic">
                                Make this material publicly accessible
                            </label>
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
            sidebar.classList.toggle('hide');
        }

        // Publish Material Function
        async function publishMaterial() {
            const form = document.getElementById('publishMaterialForm');
            
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const formData = new FormData(form);
            
            try {
                const response = await fetch('/api/materials', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        // Add your auth token here if needed
                        // 'Authorization': 'Bearer ' + localStorage.getItem('token')
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    alert('Material published successfully!');
                    const modal = bootstrap.Modal.getInstance(document.getElementById('publishModal'));
                    modal.hide();
                    form.reset();
                    // Reload the page or update the materials list
                    location.reload();
                } else {
                    alert('Error: ' + (data.detail || 'Failed to publish material'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error publishing material. Please try again.');
            }
        }

        // Update Material Function
        async function updateMaterial() {
            const form = document.getElementById('editMaterialForm');
            
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const materialId = document.getElementById('editMaterialId').value;
            const formData = new FormData(form);
            
            try {
                const response = await fetch(`/api/materials/${materialId}`, {
                    method: 'PUT',
                    body: formData,
                    headers: {
                        // Add your auth token here if needed
                        // 'Authorization': 'Bearer ' + localStorage.getItem('token')
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    alert('Material updated successfully!');
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editModal'));
                    modal.hide();
                    // Reload the page or update the materials list
                    location.reload();
                } else {
                    alert('Error: ' + (data.detail || 'Failed to update material'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error updating material. Please try again.');
            }
        }

        // Delete Material Function
        async function deleteMaterial() {
            if (!confirm('Are you sure you want to delete this material? This action cannot be undone.')) {
                return;
            }

            const materialId = document.getElementById('editMaterialId').value;
            
            try {
                const response = await fetch(`/api/materials/${materialId}`, {
                    method: 'DELETE',
                    headers: {
                        // Add your auth token here if needed
                        // 'Authorization': 'Bearer ' + localStorage.getItem('token')
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    alert('Material deleted successfully!');
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editModal'));
                    modal.hide();
                    // Reload the page or update the materials list
                    location.reload();
                } else {
                    alert('Error: ' + (data.detail || 'Failed to delete material'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error deleting material. Please try again.');
            }
        }

        // Open Edit Modal with Material Data
        function openEditModal(materialId, materialData) {
            document.getElementById('editMaterialId').value = materialId;
            document.getElementById('editMaterialTitle').value = materialData.title;
            document.getElementById('editMaterialType').value = materialData.type;
            document.getElementById('editMaterialDescription').value = materialData.description || '';
            document.getElementById('editMaterialTags').value = materialData.tags || '';
            document.getElementById('editMakePublic').checked = materialData.isPublic;
            document.getElementById('currentFileName').textContent = materialData.fileName;
            
            // Update preview based on material type
            const previewContainer = document.getElementById('materialPreview');
            previewContainer.innerHTML = '';
            
            if (materialData.type === 'video') {
                const video = document.createElement('video');
                video.controls = true;
                video.style.width = '100%';
                video.style.height = '100%';
                video.style.objectFit = 'contain';
                video.src = materialData.videoUrl || materialData.filePath;
                previewContainer.appendChild(video);
            } else if (materialData.type === 'image') {
                const img = document.createElement('img');
                img.style.width = '100%';
                img.style.height = '100%';
                img.style.objectFit = 'contain';
                img.src = materialData.thumbnail || materialData.filePath;
                previewContainer.appendChild(img);
            } else if (materialData.type === 'pdf') {
                if (materialData.thumbnail) {
                    const img = document.createElement('img');
                    img.style.width = '100%';
                    img.style.height = '100%';
                    img.style.objectFit = 'contain';
                    img.src = materialData.thumbnail;
                    previewContainer.appendChild(img);
                } else {
                    const icon = document.createElement('i');
                    icon.className = 'bi bi-file-earmark-pdf text-danger';
                    icon.style.fontSize = '4rem';
                    previewContainer.appendChild(icon);
                }
            } else {
                const icon = document.createElement('i');
                icon.className = 'bi bi-file-earmark text-secondary';
                icon.style.fontSize = '4rem';
                previewContainer.appendChild(icon);
            }
            
            const modal = new bootstrap.Modal(document.getElementById('editModal'));
            modal.show();
        }
    </script>
    <script src="../../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>