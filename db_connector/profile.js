const BASE_URL = "http://127.0.0.1:8000";
let currentUser = null;

function logout() {
    // Remove access token from localStorage
    localStorage.removeItem("access_token");

    // Redirect to auth.php
    window.location.href = "../../auth.php"; // make sure path is correct
}


// ✅ Wait for DOM to be fully loaded
window.addEventListener('DOMContentLoaded', async () => {
    console.log("DOM fully loaded");
    await loadUserProfile();
    setupAvatarPreview();
    setupFormSubmission();
});

// ✅ Load user profile data
async function loadUserProfile() {
    const access_token = localStorage.getItem("access_token");
    console.log("Token found:", access_token ? "Yes" : "No");
    
    if (!access_token) {
        console.warn("No access_token found — redirecting to login.");
        setTimeout(() => {
            window.location.href = "login.html";
        }, 1000);
        return;
    }

    try {
        const res = await fetch(`${BASE_URL}/auth/me`, {
            headers: {
                "Authorization": `Bearer ${access_token}`
            }
        });

        if (!res.ok) {
            if (res.status === 401) {
                console.error("Token expired or invalid");
                localStorage.removeItem("access_token");
                window.location.href = "login.html";
                return;
            }
            throw new Error("Failed to load user info");
        }

        currentUser = await res.json();
        console.log("✅ Loaded user:", currentUser);

        // Populate form with user data
        populateForm(currentUser);

        // ✅ Update welcome message
        const welcomeName = document.getElementById("welcomeName");
        if (welcomeName) {
            welcomeName.textContent = currentUser.username || "User";
        }

        // Hide loading, show form
        const loadingState = document.getElementById('loadingState');
        const profileForm = document.getElementById('profileForm');
        
        if (loadingState) loadingState.style.display = 'none';
        if (profileForm) profileForm.style.display = 'block';

    } catch (err) {
        console.error("❌ Error loading user:", err);
        const loadingState = document.getElementById('loadingState');
        if (loadingState) {
            loadingState.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Failed to load profile. Please try again or <a href="login.html">login again</a>.
                </div>
            `;
        }
    }
}

// ✅ Populate form fields with user data
function populateForm(user) {
    // Update avatar
    const avatarDiv = document.getElementById('avatarPreview');
    if (avatarDiv) {
        if (user.profile_image) {

            const imageUrl = user.profile_image.startsWith('http')
             ? user.profile_image : 
             `${BASE_URL}${user.profile_image}`;

            avatarDiv.style.backgroundImage = `url(${imageUrl})`;
            avatarDiv.style.backgroundSize = "cover";
            avatarDiv.style.backgroundPosition = "center";
            avatarDiv.textContent = ""; // Clear initials
        } else {
            const initials = user.username.substring(0, 2).toUpperCase();
            avatarDiv.textContent = initials;
            avatarDiv.style.backgroundImage = "none";
        }
    }

    // Update display name and email
    const displayUsername = document.getElementById('displayUsername');
    const displayEmail = document.getElementById('displayEmail');
    
    if (displayUsername) displayUsername.textContent = user.username;
    if (displayEmail) displayEmail.textContent = user.email;

    // Update form fields
    const fullNameInput = document.getElementById('full_name');
    const emailInput = document.getElementById('email');
    const roleSelect = document.getElementById('role');
    
    if (fullNameInput) fullNameInput.value = user.username || '';
    if (emailInput) emailInput.value = user.email || '';
    
    // Set role
    if (roleSelect) {
        roleSelect.value = user.is_professional ? 'professional' : 'student';
    }
}

// ✅ Setup avatar preview on file selection
function setupAvatarPreview() {
    const avatarInput = document.getElementById('avatar');
    if (!avatarInput) return;
    
    avatarInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (event) => {
                const avatarDiv = document.getElementById('avatarPreview');
                if (avatarDiv) {
                    avatarDiv.style.backgroundImage = `url(${event.target.result})`;
                    avatarDiv.style.backgroundSize = "cover";
                    avatarDiv.style.backgroundPosition = "center";
                    avatarDiv.textContent = ""; // Clear initials
                }
            };
            reader.readAsDataURL(file);
        }
    });
}

// ✅ Setup form submission
function setupFormSubmission() {
    const form = document.getElementById('profileForm');
    if (!form) return;
    
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        await updateProfile();
    });
}

// ✅ Update profile (username and avatar)
async function updateProfile() {
    const access_token = localStorage.getItem("access_token");
    if (!access_token) {
        alert("⚠️ You need to log in first.");
        window.location.href = "login.html";
        return;
    }

    const saveButton = document.getElementById('saveChanges');
    if (!saveButton) return;
    
    const originalText = saveButton.innerHTML;
    saveButton.disabled = true;
    saveButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';

    try {
        const newUsername = document.getElementById('full_name').value.trim();
        
        // Check if username changed
        if (newUsername !== currentUser.username) {
            // Update username via API
            const updateResponse = await fetch(`${BASE_URL}/users/${currentUser.id}`, {
                method: "PUT",
                headers: {
                    "Authorization": `Bearer ${access_token}`,
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    username: newUsername
                })
            });

            if (!updateResponse.ok) {
                const error = await updateResponse.json();
                throw new Error(error.detail || "Failed to update username");
            }

            console.log("✅ Username updated successfully");
        }

        // Upload avatar if selected
        const avatarInput = document.getElementById('avatar');
        if (avatarInput && avatarInput.files.length > 0) {
            await uploadAvatar(avatarInput.files[0], access_token);
            // Clear the file input after successful upload
            avatarInput.value = '';
        }

        alert("✅ Profile updated successfully!");
        await loadUserProfile(); // Reload to show updates

    } catch (err) {
        console.error("❌ Update error:", err);
        alert("⚠️ " + err.message);
    } finally {
        saveButton.disabled = false;
        saveButton.innerHTML = originalText;
    }
}

// ✅ Upload profile avatar
async function uploadAvatar(file, access_token) {
    const formData = new FormData();
    formData.append("file", file);

    const response = await fetch(`${BASE_URL}/users/upload-profile`, {
        method: "POST",
        headers: {
            "Authorization": `Bearer ${access_token}`
        },
        body: formData
    });

    if (!response.ok) {
        const error = await response.json();
        throw new Error(error.detail || "Upload failed");
    }

    const result = await response.json();
    console.log("✅ Avatar uploaded:", result);
    return result;
}

// ✅ Reset form to original values
function resetForm() {
    if (currentUser) {
        populateForm(currentUser);
        const avatarInput = document.getElementById('avatar');
        if (avatarInput) avatarInput.value = ''; // Clear file input
        alert("ℹ️ Form reset to original values");
    }
}

// ✅ Delete account with confirmation
async function deleteAccount() {
    const confirmed = confirm(
        "⚠️ WARNING: This will permanently delete your account and all associated data.\n\n" +
        "This includes:\n" +
        "• Your profile information\n" +
        "• All uploaded learning materials\n" +
        "• All activity logs\n" +
        "• All your data\n\n" +
        "This action CANNOT be undone!\n\n" +
        "Are you absolutely sure you want to delete your account?"
    );

    if (!confirmed) return;

    const doubleCheck = prompt('Type "DELETE" (in capital letters) to confirm account deletion:');
    if (doubleCheck !== "DELETE") {
        alert("❌ Account deletion cancelled. Text did not match.");
        return;
    }

    const access_token = localStorage.getItem("access_token");
    if (!access_token) {
        alert("⚠️ You need to log in first.");
        return;
    }

    try {
        // Show loading state
        const deleteButton = event.target;
        const originalText = deleteButton.innerHTML;
        deleteButton.disabled = true;
        deleteButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Deleting...';

        const response = await fetch(`${BASE_URL}/users/${currentUser.id}`, {
            method: "DELETE",
            headers: {
                "Authorization": `Bearer ${access_token}`
            }
        });

        if (!response.ok) {
            const error = await response.json();
            throw new Error(error.detail || "Failed to delete account");
        }

        alert("✅ Account deleted successfully. You will be redirected to the login page.");
        
        // Clear all local storage
        localStorage.clear();
        
        // Redirect to login page
        setTimeout(() => {
            window.location.href = "login.html";
        }, 1000);

    } catch (err) {
        console.error("❌ Delete error:", err);
        alert("⚠️ Error deleting account: " + err.message);
        
        // Re-enable button
        const deleteButton = event.target;
        deleteButton.disabled = false;
        deleteButton.innerHTML = originalText;
    }
}

// ✅ Fetch user for sidebar (if needed)
async function fetchUser() {
    const access_token = localStorage.getItem("access_token");
    if (!access_token) return;
    
    try {
        const res = await fetch(`${BASE_URL}/auth/me`, {
            headers: {
                "Authorization": `Bearer ${access_token}`
            }
        });

        if (!res.ok) throw new Error("Failed to fetch user");

        const user = await res.json();

        const sidebarName = document.getElementById("sidebar-name");
        const sidebarRole = document.getElementById("sidebar-role");
        const sidebarAvatar = document.getElementById("sidebar-avatar");

        if (sidebarName) sidebarName.textContent = user.username;
        if (sidebarRole) sidebarRole.textContent = user.is_professional ? "Professional Teacher" : "User";

        if (sidebarAvatar) {
            sidebarAvatar.textContent = ""; // Remove initials always

            if (user.profile_image) {
                // ✅ If a profile image exists (full URL or relative path)
                const imageUrl = user.profile_image.startsWith("http")
                    ? user.profile_image
                    : `${BASE_URL}${user.profile_image}`;
                
                sidebarAvatar.style.backgroundImage = `url('${imageUrl}')`;
                sidebarAvatar.style.backgroundSize = "cover";
                sidebarAvatar.style.backgroundPosition = "center";
                sidebarAvatar.style.backgroundColor = "transparent";
            } else {
                // 🚫 No profile image → remove text & show plain background
                sidebarAvatar.style.backgroundImage = "none";
                sidebarAvatar.style.backgroundColor = "#ccc"; // Light gray background
            }
        }

    } catch (err) {
        console.error("Error fetching user:", err);
    }
}

// Call sidebar fetch if elements exist
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        if (document.getElementById("sidebar-name")) {
            fetchUser();
        }
    });
} else {
    if (document.getElementById("sidebar-name")) {
        fetchUser();
    }
}