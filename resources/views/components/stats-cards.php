<?php

$api_url = 'http://127.0.0.1:8000/dashboard'; // Adjust URL as needed
$response = file_get_contents($api_url);
$data = json_decode($response, true);

// Extract values with fallbacks
$total_materials = $data['total_materials'] ?? 0;
$total_clicks = $data['total_clicks'] ?? 0;
$unique_users = $data['unique_users_clicked'] ?? 0;

// Calculate engagement rate (clicks per material)
$engagement_rate = $total_materials > 0 
    ? round(($total_clicks / $total_materials), 1) 
    : 0;

// Helper function to format numbers
function formatNumber($num) {
    if ($num >= 1000) {
        return round($num / 1000, 1) . 'K';
    }
    return $num;
}

// Function to render stat cards
function renderStatCard($icon, $number, $badge, $label, $iconColor = "#3BAFDA") {
    echo '
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <i class="bi ' . htmlspecialchars($icon) . ' fs-1 me-3" style="color:' . htmlspecialchars($iconColor) . ';"></i>
                <div class="w-100">
                    <div class="d-flex justify-content-between align-items-baseline">
                        <h4 class="mb-0">' . htmlspecialchars($number) . '</h4>
                        <span class="badge rounded-pill text-bg-success">' . htmlspecialchars($badge) . '</span>
                    </div>
                    <small class="text-muted">' . htmlspecialchars($label) . '</small>
                </div>
            </div>
        </div>
    </div>';
}
?>

<div class="row g-3 mb-4">
    <?php renderStatCard('bi-journal-text', $total_materials, '+12%', 'Learning Materials'); ?>
    <?php renderStatCard('bi-eye', formatNumber($total_clicks), '+20%', 'Total Clicks'); ?>
    <?php renderStatCard('bi-people', $unique_users, '+8%', 'Active Students'); ?>
    <?php renderStatCard('bi-graph-up', $engagement_rate, '+12%', 'Avg Clicks/Material'); ?>
</div>