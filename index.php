<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="resources/css/auth.css">
    <title>Authentication</title>
</head>
<body>
  <main class="auth-card mx-1 my-4">
    <div class="text-center">
      <div class="brand-title">Name Here</div>
      <div class="brand-sub">Connect Through Understanding</div>

      <!-- Tabs -->
      <nav class="toggle-tabs">
        <a href="#signin" class="nav-link active tab-link" data-target="signin">Sign In</a>
        <a href="#signup" class="nav-link tab-link" data-target="signup">Sign Up</a>
      </nav>
    </div>

    <!-- Components -->
    <?php include 'resources/views/components/signin.php'; ?>
    <?php include 'resources/views/components/signup.php'; ?>
  </main>

  <!-- Scripts -->
  <script>
    document.querySelectorAll('.tab-link').forEach(tab=>{
      tab.addEventListener('click',e=>{
        e.preventDefault();
        document.querySelectorAll('.tab-link').forEach(t=>t.classList.remove('active'));
        document.querySelectorAll('.tab-pane').forEach(p=>p.classList.remove('active'));
        tab.classList.add('active');
        document.getElementById(tab.dataset.target).classList.add('active');
      });
    });
  </script>
  <script src="node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../db_connector/signup.js"></script>
<script src="../../db_connector/signin.js"></script>
</body>
</html>