<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login POS</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="http://localhost/POSWEB/posweb/assets/css/style.css">
</head>

<body class="login-page">

<div class="login-card">
  <h3 class="text-center mb-4">POS SYSTEM</h3>

  <form method="POST">
    <div class="mb-3">
      <input type="text" name="username" class="form-control" placeholder="Username" required>
    </div>

    <div class="mb-4">
      <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>

    <button name="login" class="btn btn-primary w-100">Login</button>
  </form>

  <p class="text-center mt-3 text-muted small">
    © 2026 POS Web App
  </p>
</div>

</body>
</html>
