function logout() {
    // Remove access token from localStorage
    localStorage.removeItem("access_token");

    // Redirect to auth.php
    window.location.href = "../../auth.php"; // make sure path is correct
}

document.addEventListener("DOMContentLoaded", () => {

  const API_BASE_URL = "http://127.0.0.1:8000"; // or http://127.0.0.1:8001 if your FastAPI runs there



  fetch(`${API_BASE_URL}/auth/me`, {
    headers: { 
      "Authorization": "Bearer " + localStorage.getItem("access_token")
    }
  })
    .then(res => {
      if (!res.ok) throw new Error("Failed to fetch user");
      return res.json();
    })
    .then(user => {
      document.getElementById("sidebar-name").textContent = user.username;
      document.getElementById("sidebar-role").textContent = user.is_professional
        ? "Professional Teacher"
        : "User";

      const avatarDiv =  document.getElementById("sidebar-avatar");
        if (user.profile_image) {
        // ✅ If the image URL already starts with http (e.g., Cloudinary link)
        const imageUrl = user.profile_image.startsWith("http")
          ? user.profile_image
          : `${API_BASE_URL}${user.profile_image}`;

        avatarDiv.style.backgroundImage = `url('${imageUrl}')`;
        avatarDiv.style.backgroundSize = "cover";
        avatarDiv.style.backgroundPosition = "center";
        avatarDiv.textContent = ""; // Clear initials
      } else {
     // 🧩 If no profile image, show blank avatar
  avatarDiv.style.backgroundImage = "none";
  avatarDiv.style.backgroundColor = "#ccc"; // Light gray placeholder
  avatarDiv.textContent = ""; // No initials
      }
    })
    .catch(err => {
      console.error("Error fetching user:", err);
      document.getElementById("sidebar-name").textContent = "Guest";
    });
});
