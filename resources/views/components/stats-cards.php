<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <i class="bi bi-journal-text fs-1 me-3" style="color: #3BAFDA;"></i>
                <div class="w-100">
                    <div class="d-flex justify-content-between align-items-baseline">
                        <h4 class="mb-0">23</h4>
                        <span class="badge rounded-pill text-bg-success">+12%</span>
                    </div>
                    <small class="text-muted">Learning Materials</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <i class="bi bi-eye fs-1 me-3" style="color: #3BAFDA;"></i>
                <div class="w-100">
                    <div class="d-flex justify-content-between align-items-baseline">
                        <h4 class="mb-0">2.0K</h4>
                        <span class="badge rounded-pill text-bg-success">+20%</span>
                    </div>
                    <small class="text-muted">Total Views</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <i class="bi bi-people fs-1 me-3" style="color: #3BAFDA;"></i>
                <div class="w-100">
                    <div class="d-flex justify-content-between align-items-baseline">
                        <h4 class="mb-0">156</h4>
                        <span class="badge rounded-pill text-bg-success">+8%</span>
                    </div>
                    <small class="text-muted">Active Students</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <i class="bi bi-graph-up fs-1 me-3" style="color: #3BAFDA;"></i>
                <div class="w-100">
                    <div class="d-flex justify-content-between align-items-baseline">
                        <h4 class="mb-0">88%</h4>
                        <span class="badge rounded-pill text-bg-success">+12%</span>
                    </div>
                    <small class="text-muted">Engagement Rate</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
    function renderStatCard($icon, $number, $badge, $label, $iconColor = "#3BAFDA") {
        echo '
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex align-items-center">
                    <i class="bi ' . $icon . ' fs-1 me-3" style="color:' . $iconColor . ';"></i>
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <h4 class="mb-0">' . $number . '</h4>
                            <span class="badge rounded-pill text-bg-success">' . $badge . '</span>
                        </div>
                        <small class="text-muted">' . $label . '</small>
                    </div>
                </div>
            </div>
        </div>';
    }
?>