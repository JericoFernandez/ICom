<?php
    function renderSidebar($activePage = '') {
        // Define sidebar links
        $navMain = [
            ['label' => 'Dashboard', 'icon' => 'bar-chart', 'href' => 'professor-dashboard.php', 'badge' => ''],
            ['label' => 'Library materials', 'icon' => 'collection', 'href' => 'learning-materials.php', 'badge' => '26']
        ];

        $navAccount = [
            ['label' => 'Settings', 'icon' => 'gear', 'href' => 'settings.php'],
            ['label' => 'Help & Support', 'icon' => 'question-circle text-danger', 'href' => 'help.php']
        ];

        echo '<aside id="sidebar" class="sidebar hide">
            <div>
                <div class="d-flex align-items-center justify-content-between">
                    <div class="brand">Name Here <span class="pro-badge">PRO</span></div>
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
                        foreach($navAccount as $nav){
                            $active = ($activePage == $nav['href']) ? 'active' : '';
                            echo '<li><a href="'.$nav['href'].'" class="nav-link '.$active.'"><i class="bi bi-'.$nav['icon'].' me-2"></i> '.$nav['label'].'</a></li>';
                        }
        echo        '</ul>
                </div>
            </div>

            <div>
                <a href="logout.php" class="btn btn-outline-secondary w-100"><i class="bi bi-box-arrow-right me-2"></i> Sign Out</a>
            </div>
        </aside>';
    }
?>
