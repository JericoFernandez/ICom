<aside id="sidebar" class="sidebar hide">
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
            <ul class="nav flex-column gap-1">
                <li><a href="#" class="nav-link active"><i class="bi bi-bar-chart me-2"></i> Dashboard</a></li>
                <li><a href="#" class="nav-link d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-collection me-2"></i> Content Library</span>
                    <span class="badge rounded-pill bg-primary">26</span>
                </a></li>
            </ul>
        </div>

        <div class="nav-section">
            <h6>Account</h6>
            <ul class="nav flex-column gap-1">
                <li><a href="#" class="nav-link"><i class="bi bi-gear me-2"></i> Settings</a></li>
                <li><a href="#" class="nav-link"><i class="bi bi-question-circle me-2 text-danger"></i> Help & Support</a></li>
            </ul>
        </div>
    </div>

    <div>
        <a href="#" class="btn btn-outline-secondary w-100"><i class="bi bi-box-arrow-right me-2"></i> Sign Out</a>
    </div>
</aside>

<?php
    function renderSidebar($activePage = "dashboard") {
        echo '
        <aside id="sidebar" class="sidebar hide">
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
                    <ul class="nav flex-column gap-1">
                        <li>
                            <a href="dashboard.php" class="nav-link '.($activePage == "dashboard" ? "active" : "").'">
                                <i class="bi bi-bar-chart me-2"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="library.php" class="nav-link d-flex justify-content-between align-items-center '.($activePage == "library" ? "active" : "").'">
                                <span><i class="bi bi-collection me-2"></i> Content Library</span>
                                <span class="badge rounded-pill bg-primary">26</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="nav-section">
                    <h6>Account</h6>
                    <ul class="nav flex-column gap-1">
                        <li><a href="settings.php" class="nav-link '.($activePage == "settings" ? "active" : "").'"><i class="bi bi-gear me-2"></i> Settings</a></li>
                        <li><a href="help.php" class="nav-link '.($activePage == "help" ? "active" : "").'"><i class="bi bi-question-circle me-2 text-danger"></i> Help & Support</a></li>
                    </ul>
                </div>
            </div>

            <div>
                <a href="logout.php" class="btn btn-outline-secondary w-100"><i class="bi bi-box-arrow-right me-2"></i> Sign Out</a>
            </div>
        </aside>';
    }
?>
