//  Load user info and show avatar when page loads
document.addEventListener("DOMContentLoaded", async () => {
    const token = localStorage.getItem("access_token");
    if (!token) {
        console.warn("No token found — please log in.");
        return;
    }

    try {
        const res = await fetch("http://127.0.0.1:8000/auth/me", {
            headers: {
                "Authorization": `Bearer ${token}`
            }
        });

        if (!res.ok) {
            throw new Error("Failed to load user info");
        }

        const user = await res.json();
        console.log(" Loaded user:", user);

        // Update avatar preview
        const avatarDiv = document.querySelector(".rounded-circle");
        if (user.profile_image) {
            avatarDiv.style.backgroundImage = `url(${user.profile_image})`;
            avatarDiv.style.backgroundSize = "cover";
            avatarDiv.style.backgroundPosition = "center";
            avatarDiv.style.color = "transparent"; // hide initials
        } else {
            avatarDiv.textContent = user.username.charAt(0).toUpperCase();
        }

        // Update username and email display
        document.querySelector("h5").textContent = user.username;
        document.querySelector("small.text-muted").textContent = user.email;

    } catch (err) {
        console.error(" Error loading user:", err);
    }
});


//  Upload profile image when clicking Save Changes
document.getElementById("saveChanges").addEventListener("click", async (e) => {
    e.preventDefault();

    const avatarInput = document.getElementById("avatar");
    const file = avatarInput.files[0];

    if (!file) {
        alert("Please select a file first.");
        return;
    }

    const token = localStorage.getItem("access_token");
    if (!token) {
        alert("User not logged in. Please log in first.");
        return;
    }

    try {
        const formData = new FormData();
        formData.append("file", file);

        const uploadResponse = await fetch("http://127.0.0.1:8000/users/upload-profile", {
            method: "POST",
            headers: {
                "Authorization": `Bearer ${token}`
            },
            body: formData
        });

        if (!uploadResponse.ok) {
            const error = await uploadResponse.json();
            throw new Error(error.detail || "Upload failed");
        }

        const result = await uploadResponse.json();
        console.log("✅ Upload successful:", result);

        // Update avatar preview instantly
        const avatarDiv = document.querySelector(".rounded-circle");
        avatarDiv.style.backgroundImage = `url(${result.profile_image})`;
        avatarDiv.style.backgroundSize = "cover";
        avatarDiv.style.backgroundPosition = "center";
        avatarDiv.style.color = "transparent";

        alert(" Profile image uploaded successfully!");
    } catch (err) {
        console.error(" Upload error:", err);
        alert(err.message);
    }
});
