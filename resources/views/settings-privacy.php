<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/settings-privacy.css">
    <title>Privacy & Security</title>
</head>
<body>
    <!-- Top Navbar for Mobile -->
    <nav class="navbar navbar-light bg-white border-bottom d-lg-none">
        <div class="container-fluid">
            <button class="btn" onclick="toggleSidebar()"><i class="bi bi-list fs-3"></i></button>
            <span class="fw-bold">Privacy & Security</span>
        </div>
    </nav>

    <?php
        include 'components/sidebar.php';
        $currentPage = basename($_SERVER['PHP_SELF']);
        renderSidebar($currentPage);
    ?>

    <!-- Main Content -->
    <main class="content">
        
        <!-- Page Header -->
        <div class="page-header mb-4">
            <h3 class="fw-bold">Privacy & Security</h3>
            <p class="text-muted">Manage your privacy settings and account security</p>
        </div>

        <!-- Change Password Section -->
        <div class="password-card">
            <form id="changePasswordForm">
                <div class="form-group">
                    <label for="currentPassword">Current Password</label>
                    <input type="password" class="form-control" id="currentPassword" 
                           placeholder="Enter current password" required>
                </div>

                <div class="form-group">
                    <label for="newPassword">New Password</label>
                    <input type="password" class="form-control" id="newPassword" 
                           placeholder="Enter new password" required>
                </div>

                <div class="form-group">
                    <label for="confirmPassword">Confirm New Password</label>
                    <input type="password" class="form-control" id="confirmPassword" 
                           placeholder="Re-enter new password" required>
                </div>

                <!-- Password Requirements -->
                <div class="password-requirements">
                    <div class="title">
                        <i class="bi bi-info-circle"></i>
                        Password Requirement
                    </div>
                    <ul>
                        <li>Contains uppercase and lowercase letters</li>
                        <li>At least 8 characters long</li>
                        <li>Include at least one number</li>
                        <li>Contains at least one special character</li>
                    </ul>
                </div>

                <div class="action-buttons">
                    <button type="button" class="btn btn-forgot">Forgot Password</button>
                    <button type="submit" class="btn btn-update">Update Password</button>
                </div>
            </form>
        </div>

    </main>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('hide');
        }

        // Change Password Form Handler
        document.getElementById('changePasswordForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            // Validate passwords match
            if (newPassword !== confirmPassword) {
                alert('New passwords do not match!');
                return;
            }

            // Validate password requirements
            if (newPassword.length < 8) {
                alert('Password must be at least 8 characters long!');
                return;
            }

            if (!/[A-Z]/.test(newPassword) || !/[a-z]/.test(newPassword)) {
                alert('Password must contain both uppercase and lowercase letters!');
                return;
            }

            if (!/[0-9]/.test(newPassword)) {
                alert('Password must contain at least one number!');
                return;
            }

            if (!/[!@#$%^&*(),.?":{}|<>]/.test(newPassword)) {
                alert('Password must contain at least one special character!');
                return;
            }

            try {
                const response = await fetch('/api/auth/change-password', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        // Add your auth token here if needed
                        // 'Authorization': 'Bearer ' + localStorage.getItem('token')
                    },
                    body: JSON.stringify({
                        current_password: currentPassword,
                        new_password: newPassword
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    alert('Password updated successfully!');
                    document.getElementById('changePasswordForm').reset();
                } else {
                    alert('Error: ' + (data.detail || 'Failed to update password'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error updating password. Please try again.');
            }
        });
    </script>
    <script src="../../node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>