<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      background: linear-gradient(135deg, #000428, #004e92);
      color: white;
      font-family: 'Poppins', sans-serif;
    }
    .card {
      background: rgba(0,0,0,0.7);
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(255,255,255,0.1);
    }
  </style>
</head>
<body>
<div class="container d-flex align-items-center justify-content-center vh-100">
  <div class="card p-4" style="width: 400px;">
    <h3 class="text-center mb-3 text-warning">User Login</h3>
    <form id="loginForm">
      <input class="form-control mb-2" name="username" placeholder="Username" required />
      <input class="form-control mb-3" name="password" type="password" placeholder="Password" required />
      <button class="btn btn-warning w-100 fw-bold">Login</button>
    </form>
    <p class="text-center mt-3">No account yet? <a href="register.php" class="text-warning">Register</a></p>
  </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', async (e) => {
  e.preventDefault();
  const data = Object.fromEntries(new FormData(e.target).entries());
  data.action = 'login';

  const res = await fetch('api.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify(data)
  });
  const json = await res.json();

  Swal.fire({
    icon: json.success ? 'success' : 'error',
    title: json.success ? 'Welcome!' : 'Error',
    text: json.message,
    background: '#1e293b',
    color: '#fff',
    confirmButtonColor: '#facc15'
  }).then(() => {
    if (json.success) window.location = 'index.php';
  });
});
</script>
</body>
</html>
