<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100 p-3 d-flex flex-row align-items-center">
            <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:60px; height:60px; background:#68D391">
                <i class="bi bi-play-btn-fill fs-3" style="color: #276749"></i>
            </div>
            <div class="ms-3">
                <h4 class="fw-bold mb-0">10</h4>
                <small class="text-muted">Total Videos</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100 p-3 d-flex flex-row align-items-center">
            <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:60px; height:60px; background:#68D391">
                <i class="bi bi-image-fill fs-3" style="color: #276749"></i>
            </div>
            <div class="ms-3">
                <h4 class="fw-bold mb-0">8</h4>
                <small class="text-muted">Total Images</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100 p-3 d-flex flex-row align-items-center">
            <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:60px; height:60px; background:#68D391">
                <i class="bi bi-file-earmark-pdf-fill fs-3" style="color: #276749"></i>
            </div>
            <div class="ms-3">
                <h4 class="fw-bold mb-0">5</h4>
                <small class="text-muted">Total PDFs</small>
            </div>
        </div>
    </div>
</div>

<?php
    function renderQuickStats($icon, $count, $label, $bgColor = "#68D391", $iconColor = "#276749") {
        echo '
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100 p-3 d-flex flex-row align-items-center">
                <div class="rounded-4 d-flex align-items-center justify-content-center"
                    style="width:60px; height:60px; background:' . $bgColor . '">
                    <i class="bi ' . $icon . ' fs-3" style="color:' . $iconColor . '"></i>
                </div>
                <div class="ms-3">
                    <h4 class="fw-bold mb-0">' . $count . '</h4>
                    <small class="text-muted">' . $label . '</small>
                </div>
            </div>
        </div>';
    }
?>