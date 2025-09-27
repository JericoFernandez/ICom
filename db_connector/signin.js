
    const loginForm  = document.getElementById("loginForm");

    loginForm .addEventListener("submit", async function (e){
        e.preventDefault();

    const email = document.getElementById("emailSignin").value;
    const password = document.getElementById("passwordSignin").value; 

    if(!email || !password){
        alert("pls fill all fields");
        return;
    }

    try{
        const response = await fetch("http://127.0.0.1:8000/auth/login", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({email, password})
        });

          const data = await response.json();

        if(!response.ok){
            const errorData = await response.json();
            alert(errorData.detail || "Login Failed");
            return;
        }

        console.log("Login Successful: ", data);

        localStorage.setItem("access_token", data.access_token);
        localStorage.setItem("refresh_token", data.refresh_token);
        localStorage.setItem("is_professional", data.is_professional);

        if(data.is_professional){

            alert("Successfully log as Professional");
            //handle here the screen navigation for professional
        }else{
             alert("Successfully log as User");
            //handle here the screen navigation for student/user
        }

        loginForm.reset();
    }catch(err){
        console.error("Login error", err);
    }

    });