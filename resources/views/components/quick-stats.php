<?php
// Fetch data from FastAPI backend
function fetchDashboardStats($api_url = 'http://127.0.0.1:8000/dashboard') {
    try {
        $context = stream_context_create([
            'http' => [
                'timeout' => 5,
                'ignore_errors' => true
            ]
        ]);
        
        $response = @file_get_contents($api_url, false, $context);
        
        if ($response === false) {
            error_log("Failed to fetch dashboard stats from API");
            return null;
        }
        
        $data = json_decode($response, true);
        return $data;
        
    } catch (Exception $e) {
        error_log("Error fetching dashboard stats: " . $e->getMessage());
        return null;
    }
}

// Fetch the stats
$stats = fetchDashboardStats();

// Set values with fallbacks
$total_materials = $stats['total_materials'] ?? 0;
$total_clicks = $stats['total_clicks'] ?? 0;
$unique_users = $stats['unique_users_clicked'] ?? 0;

// Helper function to render stat cards
function renderQuickStats($icon, $count, $label, $bgColor = "#68D391", $iconColor = "#276749") {
    echo '
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100 p-3 d-flex flex-row align-items-center">
            <div class="rounded-4 d-flex align-items-center justify-content-center"
                style="width:60px; height:60px; background:' . htmlspecialchars($bgColor) . '">
                <i class="bi ' . htmlspecialchars($icon) . ' fs-3" style="color:' . htmlspecialchars($iconColor) . '"></i>
            </div>
            <div class="ms-3">
                <h4 class="fw-bold mb-0">' . htmlspecialchars($count) . '</h4>
                <small class="text-muted">' . htmlspecialchars($label) . '</small>
            </div>
        </div>
    </div>';
}
?>

<div class="row g-3 mb-4">
    <?php renderQuickStats('bi-journal-text', $total_materials, 'Total Materials'); ?>
    <?php renderQuickStats('bi-cursor-fill', $total_clicks, 'Total Clicks', '#FBD38D', '#744210'); ?>
    <?php renderQuickStats('bi-people-fill', $unique_users, 'Active Users', '#90CDF4', '#2C5282'); ?>
</div>