<div id="signin" class="tab-pane active">

    <form id="loginForm" method="post" action="">

    <form method="post" action="">

        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>

                <input type="email" id="emailSignin" name="email" class="form-control" placeholder="Enter your email" required>

                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>

            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>

                <input type="password" id="passwordSignin"  name="password" class="form-control" placeholder="Enter your password" required>
                
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remember">
                <label class="form-check-label small" for="remember">Remember me</label>
            </div>
            <a href="#" class="small text-decoration-none">Trouble signing in?</a>
        </div>
        <button type="submit" class="btn btn-primary w-100 btn-sign">Sign in</button>
    </form>
</div>
