<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recent Activity</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <div class=" mt-5">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center border-0">
                <h6 class="mb-0 fw-bold">Recent Activity</h6>
                <button class="btn btn-sm btn-outline-primary" onclick="loadActivities(100)">View All</button>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0" id="activity-list">
                    <li class="text-center">
                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const API_BASE_URL = 'http://127.0.0.1:8000'; // Change to your API URL

        // Format timestamp to relative time
        
        function formatTimeAgo(timestamp) {
            const now = new Date();
            const past = new Date(timestamp);
            const diff = now - past;
            
            const minutes = Math.floor(diff / 60000);
            const hours = Math.floor(diff / 3600000);
            const days = Math.floor(diff / 86400000);
            const weeks = Math.floor(diff / 604800000);
            const months = Math.floor(diff / 2592000000);
            
            if (minutes < 1) return 'Just now';
            if (minutes < 60) return `${minutes} minute${minutes !== 1 ? 's' : ''} ago`;
            if (hours < 24) return `${hours} hour${hours !== 1 ? 's' : ''} ago`;
            if (days < 7) return `${days} day${days !== 1 ? 's' : ''} ago`;
            if (weeks < 4) return `${weeks} week${weeks !== 1 ? 's' : ''} ago`;
            return `${months} month${months !== 1 ? 's' : ''} ago`;
        }

        // Format activity title
        function formatActivityTitle(action, targetType) {
            const actions = {
                'published': 'Published',
                'uploaded': 'Uploaded',
                'created': 'Created',
                'edited': 'Edited',
                'deleted': 'Deleted',
                'clicked': 'Clicked',
                'viewed': 'Viewed',
                'opened': 'Opened',
                'shared': 'Shared',
                'downloaded': 'Downloaded',
                'commented': 'Commented on',
                'liked': 'Liked'
            };
            
            const actionText = actions[action] || action.charAt(0).toUpperCase() + action.slice(1);
            return `${actionText} ${targetType}`;
        }

        // Load activities from API
        function loadActivities(limit = 10) {
            const token = localStorage.getItem("access_token");
    if (!token) {
        console.warn("No token found — please log in.");
        return;
    }

            const activityList = document.getElementById('activity-list');
            activityList.innerHTML = '<li class="text-center"><div class="spinner-border spinner-border-sm text-primary" role="status"><span class="visually-hidden">Loading...</span></div></li>';

            fetch(`${API_BASE_URL}/materials/recent-activity` , {
                 headers: {
                "Authorization": `Bearer ${token}`
            }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(activities => {
                    if (activities.length === 0) {
                        activityList.innerHTML = '<li class="text-muted text-center">No recent activity</li>';
                        return;
                    }

                    activityList.innerHTML = activities.map((activity, index) => `
                        <li class="d-flex justify-content-between align-items-start ${index < activities.length - 1 ? 'mb-3' : ''}">
                            <div>
                                <div class="fw-semibold">${formatActivityTitle(activity.action, activity.target_type)}</div>
                                <small class="text-muted">${formatTimeAgo(activity.timestamp)}</small>
                            </div>
                        </li>
                    `).join('');
                })
                .catch(error => {
                    console.error('Error loading activities:', error);
                    activityList.innerHTML = '<li class="text-danger text-center">Failed to load activities</li>';
                });
        }

        // Load activities on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadActivities();
        });
    </script>
</body>
</html>