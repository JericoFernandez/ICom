// Get the form element
const form = document.getElementById("signupForm");

form.addEventListener("submit", async function (e) {
    e.preventDefault();

    // Get input values by ID
    const username = document.getElementById("fullnameSignup").value.trim();
    const email = document.getElementById("emailSignup").value.trim();
    const password = document.getElementById("passwordSignup").value.trim();
    const role = document.querySelector("input[name='role']:checked").value;

    console.log("validation: ", {username, email, password})
    // Simple validation
    if (!username || !email || !password) {
        alert("Please fill all fields");
        return;
    }

    // Build JSON payload matching UserCreate
    const payload = {
        username: username,
        email: email,
        password: password,
        is_professional: role === "professional"
    };

    console.log("Submitting payload:", payload);

    try {
        const response = await fetch("http://127.0.0.1:8000/auth/signup", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });

        const data = await response.json();

        if (response.ok) {
            const role = data.is_professional ? "Professional" : "User"
            alert(`Signup successful! Welcome, ${data.username} (${role})`);
            form.reset();
        } else {
            alert(`Error: ${data.detail}`);
        }
    } catch (err) {
        console.error(err);
        alert("Something went wrong. Please try again later.");
    }
});
