<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center border-0">
        <h6 class="mb-0 fw-bold">Recent Activity</h6>
        <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body">
        <ul class="list-unstyled mb-0">
            <li class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="fw-semibold">Uploaded new video</div>
                    <small class="text-muted">2 hours ago</small>
                </div>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">View</a></li>
                        <li><a class="dropdown-item" href="#">Edit</a></li>
                        <li><a class="dropdown-item" href="#">Delete</a></li>
                    </ul>
                </div>
            </li>
            <li class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="fw-semibold">Added a new document</div>
                    <small class="text-muted">5 hours ago</small>
                </div>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">View</a></li>
                        <li><a class="dropdown-item" href="#">Edit</a></li>
                        <li><a class="dropdown-item" href="#">Delete</a></li>
                    </ul>
                </div>
            </li>
            <li class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="fw-semibold">Student joined class</div>
                    <small class="text-muted">1 day ago</small>
                </div>
                <div class="dropdown">
                    <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">View</a></li>
                        <li><a class="dropdown-item" href="#">Edit</a></li>
                        <li><a class="dropdown-item" href="#">Delete</a></li>
                    </ul>
                </div>
            </li>
        </ul>
    </div>
</div>

<?php
    function renderActivityItem($title, $time) {
        echo '
        <li class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <div class="fw-semibold">' . $title . '</div>
                <small class="text-muted">' . $time . '</small>
            </div>
            <div class="dropdown">
                <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#">View</a></li>
                    <li><a class="dropdown-item" href="#">Edit</a></li>
                    <li><a class="dropdown-item" href="#">Delete</a></li>
                </ul>
            </div>
        </li>';
    }
?>