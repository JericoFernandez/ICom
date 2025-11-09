<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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
        <div class="card shadow-sm border-0 mb-4" id="searchFilterCard">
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
                    <ul class="nav filter-tabs d-flex flex-row flex-wrap gap-2 justify-content-center" id="filterTabs">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" data-filter="all">All (<span id="count-all">0</span>)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-filter="video">Videos (<span id="count-video">0</span>)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-filter="image">Images (<span id="count-image">0</span>)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-filter="pdf">PDFs (<span id="count-pdf">0</span>)</a>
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
            <div class="row" id="materialsContainer">
                <!-- Loading state -->
                <div class="col-12 text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted mt-3">Loading materials...</p>
                </div>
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
                        <input type="hidden" id="editCurrentFilePath" name="current_file_path">
                        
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
                                <div id="materialPreview" class="material-preview d-flex justify-content-center align-items-center" style="min-height: 150px;">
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
                     
                        <div class="mb-3" style="display:none;">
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
        const BASE_URL = "http://127.0.0.1:8000";
        
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('hide');
        }

        // ✅ Publish Material Function
        async function publishMaterial() {
            const form = document.getElementById('publishMaterialForm');

            
             if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

     const materialTypeSelect = document.getElementById("materialType");
    const materialFileInput = document.getElementById("materialFile");
    const file = materialFileInput.files[0];
    const selectedType = materialTypeSelect.value;

    // --- File type validation ---
    function getFileExtension(filename) {
        return filename.split('.').pop().toLowerCase();
    }

    function isValidFile(file, type) {
        if (!file) return false; // no file selected
        const ext = getFileExtension(file.name);
        const mime = file.type;

        switch (type) {
            case "video":
                return ["mp4", "mov", "avi", "mkv"].includes(ext) && mime.startsWith("video/");
            case "image":
                return ["jpg", "jpeg", "png", "gif"].includes(ext) && mime.startsWith("image/");
            case "pdf":
                return ext === "pdf" && mime === "application/pdf";
            default:
                return true; // allow "other"
        }
    }

    if (!isValidFile(file, selectedType)) {
        alert("⚠️ Please select a correct file for the selected type!");
        return; // stop publishing
    }

    //If file is valid proceed to uploading

            const formData = new FormData(form);
            formData.append("user_id", localStorage.getItem("user_id"));
            
            // ✅ Explicitly add is_public value from checkbox
            const isPublicCheckbox = document.getElementById('makePublic');
            formData.set("is_public", isPublicCheckbox.checked ? "true" : "false");

            try {
                const response = await fetch(`${BASE_URL}/materials/`, {
                    method: "POST",
                    body: formData
                });

                const data = await response.json();

                if (response.ok) {
                    alert("✅ Material published successfully!");
                    const modal = bootstrap.Modal.getInstance(document.getElementById('publishModal'));
                    modal.hide();
                    form.reset();
                    fetchMaterials();
                } else {
                    alert("⚠️ Error: " + (data.detail || "Failed to publish material"));
                }
            } catch (error) {
                console.error("Error:", error);
                alert("Error publishing material. Please try again.");
            }
        }

        // ✅ Fetch all materials with improved empty state
        async function fetchMaterials() {
            const userId = localStorage.getItem("user_id");
            const materialsContainer = document.getElementById("materialsContainer");

            // Show loading state
            materialsContainer.innerHTML = `
                <div class="col-12 text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted mt-3">Loading materials...</p>
                </div>
            `;

            try {
                const response = await fetch(`${BASE_URL}/materials/${userId}/materials`);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const materials = await response.json();

                // Clear container
                materialsContainer.innerHTML = "";

                // Check if no materials
                if (!materials || materials.length === 0) {
                    materialsContainer.innerHTML = `
                        <div class="col-12">
                            <div class="card shadow-sm border-0 text-center py-5">
                                <div class="card-body">
                                    <i class="bi bi-folder2-open text-muted" style="font-size: 4rem;"></i>
                                    <h5 class="mt-4 mb-3 fw-bold">No Materials Yet</h5>
                                    <p class="text-muted mb-4">
                                        You haven't uploaded any learning materials yet.<br>
                                        Start by publishing your first material to share with students.
                                    </p>
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#publishModal">
                                        <i class="bi bi-upload me-2"></i>Publish Your First Material
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    document.getElementById('searchFilterCard').style.display = 'none';
                    updateCounts({ video: 0, image: 0, pdf: 0, all: 0 });
                    return;
                }

                document.getElementById('searchFilterCard').style.display = 'block';

                const counts = materials.reduce((acc, material) => {
                    acc[material.file_type] = (acc[material.file_type] || 0) + 1;
                    acc.all++;
                    return acc;
                }, { video: 0, image: 0, pdf: 0, all: 0 });

                updateCounts(counts);

                materials.forEach(material => {
                    const filePath = material.file_path.startsWith("/") ? material.file_path : "/" + material.file_path;
                    const fileUrl = `${BASE_URL}${filePath}`;

                    let previewHTML = "";
                    switch (material.file_type) {
                        case "image":
                            previewHTML = `<img src="${fileUrl}" class="card-img-top" alt="${material.title}" style="height:200px;object-fit:cover;border-top-left-radius:.5rem;border-top-right-radius:.5rem;">`;
                            break;
                        case "video":
                            previewHTML = `<video src="${fileUrl}" class="card-img-top" controls style="height:200px;object-fit:cover;border-top-left-radius:.5rem;border-top-right-radius:.5rem;"></video>`;
                            break;
                        case "pdf":
                            previewHTML = `<div class="d-flex justify-content-center align-items-center" style="height:200px;background:#f8f9fa;">
                                                <i class="bi bi-file-earmark-pdf text-danger fs-1"></i>
                                           </div>`;
                            break;
                        default:
                            previewHTML = `<div class="d-flex justify-content-center align-items-center" style="height:200px;background:#f8f9fa;">
                                                <i class="bi bi-file-earmark text-secondary fs-1"></i>
                                           </div>`;
                    }

                    const card = document.createElement("div");
                   card.className = "col-md-3 mb-4 media-item";
                    card.dataset.type = material.file_type.toLowerCase();
                
                    card.innerHTML = `
                        <div class="card shadow-sm border-0 h-100">
                            ${previewHTML}
                            <div class="card-body">
                                <h6 class="fw-bold">${escapeHtml(material.title)}</h6>
                                <p class="text-muted small mb-1">${escapeHtml(material.description || "No description")}</p>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted">${material.file_type.toUpperCase()}</small>
                                    <span class="badge ${material.is_public ? 'bg-success' : 'bg-secondary'}">
                                        ${material.is_public ? 'Public' : 'Private'}
                                    </span>
                                </div>
                                <button class="btn btn-sm btn-outline-primary w-100" 
                                        onclick='openEditModal(${material.id}, ${JSON.stringify(material).replace(/'/g, "&#39;")})'>
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                            </div>
                        </div>
                    `;
                    materialsContainer.appendChild(card);
                });

            } catch (error) {
                console.error("Error fetching materials:", error);
                materialsContainer.innerHTML = `
                    <div class="col-12">
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                            <div>
                                <strong>Error Loading Materials</strong>
                                <p class="mb-0">Could not connect to the server. Please check if the backend is running.</p>
                            </div>
                        </div>
                    </div>
                `;
            }
        }

function setupFilterTabs() {
    const filterTabs = document.querySelectorAll("#filterTabs .nav-link");

    filterTabs.forEach(tab => {
        tab.addEventListener("click", e => {
            e.preventDefault();

            // Toggle active state
            filterTabs.forEach(t => t.classList.remove("active"));
            tab.classList.add("active");

            const filterType = tab.dataset.filter;

            // Query items dynamically
            const items = document.querySelectorAll(".media-item");

            items.forEach(item => {
                if (filterType === "all" || item.dataset.type === filterType) {
                    item.style.display = "block";
                } else {
                    item.style.display = "none";
                }
            });
        });
    });
}



        // ✅ Search Materials
async function searchMaterials() {
    const query = document.getElementById("searchMaterial").value.trim().toLowerCase();
    const userId = localStorage.getItem("user_id");

    if (!query) {
        // If empty, fetch all materials again
        fetchMaterials();
        return;
    }

    const materialsContainer = document.getElementById("materialsContainer");
    materialsContainer.innerHTML = `
        <div class="col-12 text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Searching...</span>
            </div>
            <p class="text-muted mt-3">Searching materials...</p>
        </div>
    `;

    try {
        // Fetch all materials first (if backend doesn't have search API)
        const response = await fetch(`${BASE_URL}/materials/${userId}/materials`);
        const materials = await response.json();

        // Filter materials by title or type
        const filtered = materials.filter(material =>
            material.title.toLowerCase().includes(query) ||
            material.file_type.toLowerCase().includes(query)
        );

        materialsContainer.innerHTML = "";

        if (filtered.length === 0) {
            materialsContainer.innerHTML = `
                <div class="col-12 text-center py-5">
                    <i class="bi bi-search text-muted" style="font-size:3rem;"></i>
                    <h5 class="mt-3 fw-bold">No results found</h5>
                    <p class="text-muted">No learning materials matched "${query}".</p>
                </div>
            `;
            return;
        }

        filtered.forEach(material => {
            const filePath = material.file_path.startsWith("/") ? material.file_path : "/" + material.file_path;
            const fileUrl = `${BASE_URL}${filePath}`;

            let previewHTML = "";
            switch (material.file_type) {
                case "image":
                    previewHTML = `<img src="${fileUrl}" class="card-img-top" alt="${material.title}" style="height:200px;object-fit:cover;border-top-left-radius:.5rem;border-top-right-radius:.5rem;">`;
                    break;
                case "video":
                    previewHTML = `<video src="${fileUrl}" class="card-img-top" controls style="height:200px;object-fit:cover;border-top-left-radius:.5rem;border-top-right-radius:.5rem;"></video>`;
                    break;
                case "pdf":
                    previewHTML = `<div class="d-flex justify-content-center align-items-center" style="height:200px;background:#f8f9fa;">
                                        <i class="bi bi-file-earmark-pdf text-danger fs-1"></i>
                                   </div>`;
                    break;
                default:
                    previewHTML = `<div class="d-flex justify-content-center align-items-center" style="height:200px;background:#f8f9fa;">
                                        <i class="bi bi-file-earmark text-secondary fs-1"></i>
                                   </div>`;
            }

            const card = document.createElement("div");
            card.className = "col-md-3 mb-4 media-item";
            card.dataset.type = material.file_type.toLowerCase();

            card.innerHTML = `
                <div class="card shadow-sm border-0 h-100">
                    ${previewHTML}
                    <div class="card-body">
                        <h6 class="fw-bold">${escapeHtml(material.title)}</h6>
                        <p class="text-muted small mb-1">${escapeHtml(material.description || "No description")}</p>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-muted">${material.file_type.toUpperCase()}</small>
                            <span class="badge ${material.is_public ? 'bg-success' : 'bg-secondary'}">
                                ${material.is_public ? 'Public' : 'Private'}
                            </span>
                        </div>
                        <button class="btn btn-sm btn-outline-primary w-100" 
                                onclick='openEditModal(${material.id}, ${JSON.stringify(material).replace(/'/g, "&#39;")})'>
                            <i class="bi bi-pencil"></i> Edit
                        </button>
                    </div>
                </div>
            `;
            materialsContainer.appendChild(card);
        });

    } catch (error) {
        console.error("Search error:", error);
        materialsContainer.innerHTML = `
            <div class="col-12 text-center py-5">
                <div class="alert alert-danger">Error performing search. Please try again.</div>
            </div>
        `;
    }
}
        

        function updateCounts(counts) {
            document.getElementById('count-all').textContent = counts.all || 0;
            document.getElementById('count-video').textContent = counts.video || 0;
            document.getElementById('count-image').textContent = counts.image || 0;
            document.getElementById('count-pdf').textContent = counts.pdf || 0;
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        async function updateMaterial() {
            const form = document.getElementById('editMaterialForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const materialId = document.getElementById('editMaterialId').value;
            const formData = new FormData();
            
            formData.append("title", document.getElementById('editMaterialTitle').value);
            formData.append("description", document.getElementById('editMaterialDescription').value || "");
            formData.append("file_type", document.getElementById('editMaterialType').value);
            formData.append("is_public", document.getElementById('editMakePublic').checked ? "true" : "false");
            formData.append("uploaded_by", localStorage.getItem("user_id"));
            formData.append("current_file_path", document.getElementById('editCurrentFilePath').value);

            const fileInput = document.getElementById('editMaterialFile');
            if (fileInput && fileInput.files.length > 0) {
                formData.append("file", fileInput.files[0]);
            }

            try {
                const response = await fetch(`${BASE_URL}/materials/${materialId}`, {
                    method: "PUT",
                    body: formData
                });

                const data = await response.json();

                if (response.ok) {
                    alert("✅ Material updated successfully!");
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editModal'));
                    modal.hide();
                    form.reset();
                    fetchMaterials();
                } else {
                    alert("⚠️ Error: " + (data.detail || "Failed to update material"));
                }
            } catch (error) {
                console.error("Error:", error);
                alert("Error updating material. Please try again.");
            }
        }

        async function deleteMaterial() {
            if (!confirm("Are you sure you want to delete this material? This action cannot be undone.")) {
                return;
            }

            const materialId = document.getElementById("editMaterialId").value;
            const userId = localStorage.getItem("user_id");

            try {
                const response = await fetch(`${BASE_URL}/materials/${materialId}?user_id=${userId}`, {
                    method: "DELETE",
                });

                const data = await response.json();

                if (response.ok) {
                    alert("🗑️ Material deleted successfully!");
                    const modal = bootstrap.Modal.getInstance(document.getElementById("editModal"));
                    modal.hide();
                    fetchMaterials();
                } else {
                    alert("⚠️ Error: " + (data.detail || "Failed to delete material"));
                }
            } catch (error) {
                console.error("Error deleting material:", error);
                alert("Error deleting material. Please try again.");
            }
        }

        function openEditModal(materialId, materialData) {
            document.getElementById('editMaterialId').value = materialId;
            document.getElementById('editCurrentFilePath').value = materialData.file_path || '';
            document.getElementById('editMaterialTitle').value = materialData.title || '';
            document.getElementById('editMaterialType').value = materialData.file_type || '';
            document.getElementById('editMaterialDescription').value = materialData.description || '';
            document.getElementById('editMaterialTags').value = materialData.tags || '';
            document.getElementById('editMakePublic').checked = materialData.is_public !== false;

            const fileName = materialData.file_path ? materialData.file_path.split('/').pop() : materialData.title || 'Unknown file';
            document.getElementById('currentFileName').textContent = fileName;

            const previewContainer = document.getElementById('materialPreview');
            previewContainer.innerHTML = "";

            const filePath = materialData.file_path.startsWith("/") ? materialData.file_path : "/" + materialData.file_path;
            const fileUrl = `${BASE_URL}${filePath}`;

            switch (materialData.file_type) {
                case "image":
                    const img = document.createElement("img");
                    img.src = fileUrl;
                    img.style.width = "100%";
                    img.style.height = "auto";
                    img.style.maxHeight = "200px";
                    img.style.objectFit = "contain";
                    img.alt = materialData.title;
                    previewContainer.appendChild(img);
                    break;

                case "video":
                    const video = document.createElement("video");
                    video.src = fileUrl;
                    video.controls = true;
                    video.style.width = "100%";
                    video.style.height = "auto";
                    video.style.maxHeight = "200px";
                    video.style.objectFit = "contain";
                    previewContainer.appendChild(video);
                    break;

                case "pdf":
                    const pdfIcon = document.createElement("i");
                    pdfIcon.className = "bi bi-file-earmark-pdf text-danger";
                    pdfIcon.style.fontSize = "4rem";
                    previewContainer.appendChild(pdfIcon);
                    break;

                default:
                    const fileIcon = document.createElement("i");
                    fileIcon.className = "bi bi-file-earmark text-secondary";
                    fileIcon.style.fontSize = "4rem";
                    previewContainer.appendChild(fileIcon);
            }

            const modal = new bootstrap.Modal(document.getElementById('editModal'));
            modal.show();
        }
// ✅ Fetch user for sidebar (if needed)
async function fetchUser() {
    const access_token = localStorage.getItem("access_token");
    if (!access_token) return;
    
    try {
        const res = await fetch(`${BASE_URL}/auth/me`, {
            headers: {
                "Authorization": `Bearer ${access_token}`
            }
        });

        if (!res.ok) throw new Error("Failed to fetch user");

        const user = await res.json();

        const sidebarName = document.getElementById("sidebar-name");
        const sidebarRole = document.getElementById("sidebar-role");
        const sidebarAvatar = document.getElementById("sidebar-avatar");

        if (sidebarName) sidebarName.textContent = user.username;
        if (sidebarRole) sidebarRole.textContent = user.is_professional ? "Professional Teacher" : "User";

        if (sidebarAvatar) {
            sidebarAvatar.textContent = ""; // Remove initials always

            if (user.profile_image) {
                // ✅ If a profile image exists (full URL or relative path)
                const imageUrl = user.profile_image.startsWith("http")
                    ? user.profile_image
                    : `${BASE_URL}${user.profile_image}`;
                
                sidebarAvatar.style.backgroundImage = `url('${imageUrl}')`;
                sidebarAvatar.style.backgroundSize = "cover";
                sidebarAvatar.style.backgroundPosition = "center";
                sidebarAvatar.style.backgroundColor = "transparent";
            } else {
                // 🚫 No profile image → remove text & show plain background
                sidebarAvatar.style.backgroundImage = "none";
                sidebarAvatar.style.backgroundColor = "#ccc"; // Light gray background
            }
        }

    } catch (err) {
        console.error("Error fetching user:", err);
    }
}


        // Initialize on page load
        document.addEventListener("DOMContentLoaded", () => {
            fetchMaterials();
            fetchUser();
            setupFilterTabs();

                // Handle search button click
    document.getElementById("searchBtn").addEventListener("click", searchMaterials);

    // Handle Enter key inside search input
    document.getElementById("searchMaterial").addEventListener("keypress", (e) => {
        if (e.key === "Enter") {
            e.preventDefault();
            searchMaterials();
        }
    });
        });

        function logout() {
    // Remove access token from localStorage
    localStorage.removeItem("access_token");

    // Redirect to auth.php
    window.location.href = "../../auth.php"; // make sure path is correct
}

    </script>
    <script src="../../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
       <script src="../../db_connector/sidebar.js"></script>
     <script src="../../db_connector/profile.js"></script>
</body>
</html>