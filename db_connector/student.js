const BASE_URL = "http://127.0.0.1:8000";
let allMaterials = [];
let filteredMaterials = [];
let currentFilter = 'all';

// ✅ Load materials when page loads
document.addEventListener('DOMContentLoaded', async () => {
    console.log("Page loaded, fetching materials...");
    await fetchAllMaterials();
    setupSearchAndFilter();
});

// ✅ Fetch all public materials
async function fetchAllMaterials() {
    const loadingState = document.getElementById('loadingState');
    const materialsContainer = document.getElementById('materialsContainer');
    const emptyState = document.getElementById('emptyState');

    try {
        loadingState.style.display = 'block';
        materialsContainer.innerHTML = '';
        emptyState.style.display = 'none';

        console.log("Fetching from:", `${BASE_URL}/materials/?skip=0&limit=100`);

        const response = await fetch(`${BASE_URL}/materials/?skip=0&limit=100`);
        
        console.log("Response status:", response.status);
        
        if (!response.ok) {
            throw new Error(`Failed to fetch materials: ${response.status}`);
        }

        const data = await response.json();
        console.log("Materials received:", data);

        // Show all materials (or filter by is_public if needed)
        allMaterials = data;
        filteredMaterials = allMaterials;

        loadingState.style.display = 'none';

        if (filteredMaterials.length === 0) {
            emptyState.style.display = 'block';
            updateStats([]);
            return;
        }

        updateStats(filteredMaterials);
        displayMaterials(filteredMaterials);

    } catch (error) {
        console.error('Error fetching materials:', error);
        loadingState.innerHTML = `
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Failed to load materials: ${error.message}
            </div>
        `;
    }
}

// ✅ Update statistics
function updateStats(materials) {
    const stats = {
        total: materials.length,
        video: materials.filter(m => m.file_type === 'video').length,
        image: materials.filter(m => m.file_type === 'image').length,
        pdf: materials.filter(m => m.file_type === 'pdf').length
    };

    document.getElementById('totalMaterials').textContent = stats.total;
    document.getElementById('totalVideos').textContent = stats.video;
    document.getElementById('totalImages').textContent = stats.image;
    document.getElementById('totalPDFs').textContent = stats.pdf;
    document.getElementById('materialsCount').textContent = `${stats.total} material${stats.total !== 1 ? 's' : ''}`;
}

// ✅ Display materials in grid
function displayMaterials(materials) {
    const container = document.getElementById('materialsContainer');
    const emptyState = document.getElementById('emptyState');
    
    container.innerHTML = '';

    if (materials.length === 0) {
        emptyState.style.display = 'block';
        return;
    }

    emptyState.style.display = 'none';

    materials.forEach(material => {
        const card = createMaterialCard(material);
        container.appendChild(card);
    });
}

// ✅ Create material card
function createMaterialCard(material) {
    const col = document.createElement('div');
    col.className = 'col-md-4';

    const filePath = material.file_path.startsWith('/') ? material.file_path : '/' + material.file_path;
    const fileUrl = `${BASE_URL}${filePath}`;

    let typeIcon = 'bi-file-earmark';
    let typeBadge = 'bg-secondary';
    let typeLabel = 'File';

    switch (material.file_type) {
        case 'video':
            typeIcon = 'bi-play-circle';
            typeBadge = 'bg-primary';
            typeLabel = 'Video';
            break;
        case 'image':
            typeIcon = 'bi-image';
            typeBadge = 'bg-success';
            typeLabel = 'Image';
            break;
        case 'pdf':
            typeIcon = 'bi-file-pdf';
            typeBadge = 'bg-danger';
            typeLabel = 'PDF';
            break;
    }

    col.innerHTML = `
        <div class="p-3 material-card h-100 d-flex flex-column">
            <div class="d-flex align-items-center mb-2">
                <span class="badge ${typeBadge} me-2">
                    <i class="${typeIcon}"></i> ${typeLabel}
                </span>
                <span class="badge bg-success">Available</span>
            </div>
            <h6 class="fw-bold">${escapeHtml(material.title)}</h6>
            <p class="text-muted small flex-grow-1">${escapeHtml(material.description || 'No description available')}</p>
            <div class="text-muted small mb-2">
                <i class="bi bi-calendar"></i> ${formatDate(material.created_at)}
            </div>
            <button class="btn btn-primary w-100 mt-auto" onclick='viewMaterial(${material.id})'>
                <i class="bi bi-eye"></i> View Material
            </button>
        </div>
    `;

    return col;
}

// ✅ View material in modal and track click
async function viewMaterial(materialId) {
    const material = allMaterials.find(m => m.id === materialId);
    if (!material) {
        console.error("Material not found:", materialId);
        return;
    }
    
    console.log("Viewing material:", material);
    
    // ✅ Track click FIRST before showing modal
    await recordMaterialClick(materialId);
    
    const filePath = material.file_path.startsWith('/') ? material.file_path : '/' + material.file_path;
    const fileUrl = `${BASE_URL}${filePath}`;

    // Update modal content
    document.getElementById('modalTitle').textContent = material.title;
    document.getElementById('modalDescription').textContent = material.description || 'No description available';
    document.getElementById('modalDate').textContent = formatDate(material.created_at);
    document.getElementById('modalAuthor').textContent = `Uploader ID: ${material.uploaded_by}`;

    // Update type badge
    let typeIcon = 'bi-file-earmark';
    let typeLabel = 'File';
    let typeBadge = 'bg-secondary';

    switch (material.file_type) {
        case 'video':
            typeIcon = 'bi-play-circle';
            typeLabel = 'Video';
            typeBadge = 'bg-primary';
            break;
        case 'image':
            typeIcon = 'bi-image';
            typeLabel = 'Image';
            typeBadge = 'bg-success';
            break;
        case 'pdf':
            typeIcon = 'bi-file-pdf';
            typeLabel = 'PDF';
            typeBadge = 'bg-danger';
            break;
    }

    document.getElementById('modalType').innerHTML = `<i class="${typeIcon} me-1"></i> ${typeLabel}`;
    document.getElementById('modalType').className = `badge ${typeBadge} me-2`;

    // Update content based on type
    const modalContent = document.getElementById('modalContent');
    
    switch (material.file_type) {
        case 'video':
            modalContent.innerHTML = `
                <div class="ratio ratio-16x9 border rounded">
                    <video controls class="rounded">
                        <source src="${fileUrl}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            `;
            break;
        case 'image':
            modalContent.innerHTML = `
                <div class="text-center">
                    <img src="${fileUrl}" class="img-fluid rounded" alt="${material.title}" style="max-height: 500px;">
                </div>
            `;
            break;
        case 'pdf':
            modalContent.innerHTML = `
                <div class="ratio ratio-16x9 border rounded">
                    <iframe src="${fileUrl}" class="rounded"></iframe>
                </div>
            `;
            break;
        default:
            modalContent.innerHTML = `
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Preview not available for this file type. Please download to view.
                </div>
            `;
    }

    // Update download and open buttons
    document.getElementById('downloadBtn').href = fileUrl;
    document.getElementById('downloadBtn').download = material.title;
    document.getElementById('openNewTabBtn').href = fileUrl;

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('materialViewerModal'));
    modal.show();
}

// ✅ Record material click
async function recordMaterialClick(materialId) {
    const userId = localStorage.getItem('user_id');
    
    if (!userId) {
        console.warn("No user_id found, skipping click tracking");
        return;
    }

    try {
        console.log("Recording click for material:", materialId, "user:", userId);
        
        const response = await fetch(`${BASE_URL}/dashboard/click`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                material_id: materialId,
                user_id: parseInt(userId)
            })
        });

        if (response.ok) {
            const result = await response.json();
            console.log("✅ Click recorded successfully:", result);
        } else {
            const error = await response.json();
            console.error("❌ Failed to record click:", error);
        }
    } catch (error) {
        console.error('Error recording click:', error);
    }
}

// ✅ Setup search and filter
function setupSearchAndFilter() {
    const searchInput = document.getElementById('searchInput');
    searchInput.addEventListener('input', (e) => {
        const searchTerm = e.target.value.toLowerCase();
        filterMaterials(currentFilter, searchTerm);
    });

    const filterButtons = document.querySelectorAll('#filterButtons button');
    filterButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            filterButtons.forEach(btn => {
                btn.classList.remove('active', 'btn-primary');
                btn.classList.add('btn-outline-secondary');
            });

            e.currentTarget.classList.add('active', 'btn-primary');
            e.currentTarget.classList.remove('btn-outline-secondary');

            currentFilter = e.currentTarget.dataset.filter;
            const searchTerm = searchInput.value.toLowerCase();
            filterMaterials(currentFilter, searchTerm);
        });
    });
}

// ✅ Filter materials
function filterMaterials(type, searchTerm = '') {
    let filtered = allMaterials;

    if (type !== 'all') {
        filtered = filtered.filter(m => m.file_type === type);
    }

    if (searchTerm) {
        filtered = filtered.filter(m => 
            m.title.toLowerCase().includes(searchTerm) ||
            (m.description && m.description.toLowerCase().includes(searchTerm))
        );
    }

    filteredMaterials = filtered;
    displayMaterials(filtered);
    
    document.getElementById('materialsCount').textContent = `${filtered.length} material${filtered.length !== 1 ? 's' : ''}`;
}

// ✅ Helper functions
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function formatDate(dateString) {
    if (!dateString) return 'Unknown date';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric' 
    });
}