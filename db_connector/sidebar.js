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
      document.getElementById("sidebar-avatar").textContent =
        user.username.slice(0, 2).toUpperCase();
    })
    .catch(err => {
      console.error("Error fetching user:", err);
      document.getElementById("sidebar-name").textContent = "Guest";
    });
});
