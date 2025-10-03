<?php
function renderSidebar($activePage = '') {
    // Define sidebar links
    $navMain = [
        ['label' => 'Dashboard', 'icon' => 'bar-chart', 'href' => 'professor-dashboard.php', 'badge' => ''],
        ['label' => 'Library materials', 'icon' => 'collection', 'href' => 'learning-materials.php', 'badge' => '26']
    ];

    // Account Section (Settings will have sub-items)
    $navAccount = [
        ['label' => 'Account', 'href' => 'profile-settings.php'],
        ['label' => 'Accessibility', 'href' => 'settings-accessibility.php'],
        ['label' => 'Privacy & Security', 'href' => 'settings-privacy.php'],
        ['label' => 'Subscription', 'href' => 'settings-subscription.php'],
    ];

    echo '<aside id="sidebar" class="sidebar hide">
        <div>
            <div class="d-flex align-items-center justify-content-between">
                <div class="brand">Icom <span class="pro-badge">PRO</span></div>
                <button class="btn d-lg-none" onclick="toggleSidebar()"><i class="bi bi-x-lg"></i></button>
            </div>

            <div class="profile d-flex align-items-center gap-3">
                <div class="avatar">JS</div>
                <div>
                    <div class="fw-semibold">Jacky Sangrones</div>
                    <small class="text-muted">Professional Teacher</small>
                </div>
            </div>

            <div class="nav-section">
                <h6>Main</h6>
                <ul class="nav flex-column gap-1">';
                    foreach($navMain as $nav){
                        $active = ($activePage == $nav['href']) ? 'active' : '';
                        echo '<li><a href="'.$nav['href'].'" class="nav-link '.$active.' d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-'.$nav['icon'].' me-2"></i> '.$nav['label'].'</span>';
                        if(!empty($nav['badge'])){
                            echo '<span class="badge rounded-pill bg-primary">'.$nav['badge'].'</span>';
                        }
                        echo '</a></li>';
                    }
    echo        '</ul>
            </div>

            <div class="nav-section">
                <h6>Account</h6>
                <ul class="nav flex-column gap-1">';

                    // Dropdown for Settings
                    echo '<li>
                            <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#settingsMenu" role="button" aria-expanded="false">
                                <span><i class="bi bi-gear me-2"></i> Settings</span>
                                <i class="bi bi-chevron-down small"></i>
                            </a>
                            <div class="collapse ps-4 '.(str_starts_with($activePage, "settings") ? "show" : "").'" id="settingsMenu">
                                <ul class="nav flex-column gap-1">';
                                    foreach($navAccount as $nav){
                                        $active = ($activePage == $nav['href']) ? 'active' : '';
                                        echo '<li><a href="'.$nav['href'].'" class="nav-link '.$active.'">'.$nav['label'].'</a></li>';
                                    }
                    echo        '</ul>
                            </div>
                        </li>';

                    // Help (outside dropdown)
                    echo '<li><a href="help-support.php" class="nav-link '.($activePage == "help-support.php" ? "active" : "").'"><i class="bi bi-question-circle text-danger me-2"></i> Help & Support</a></li>';

    echo        '</ul>
            </div>
        </div>

        <div>
            <a href="logout.php" class="btn btn-outline-secondary w-100"><i class="bi bi-box-arrow-right me-2"></i> Sign Out</a>
        </div>
    </aside>';
}
?>
