<?php
// auth/login.php
session_start();

// Jika sudah login, redirect berdasarkan role
if (isset($_SESSION['user'])) {
  if ($_SESSION['user']['role'] === 'mahasiswa') {
    header('Location: ../mahasiswa/dashboard.php');
    exit;
  } elseif ($_SESSION['user']['role'] === 'admin') {
    header('Location: ../admin/dashboard.php');
    exit;
  }
}

// Ambil pesan error jika ada
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - KRS Online</title>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: {
              dark: '#065F46',
              DEFAULT: '#047857',
              light: '#10B981',
            }
          }
        }
      }
    }
  </script>

  <!-- Font Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
  </style>
</head>

<body class="bg-slate-100 flex items-center justify-center min-h-screen">

  <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-sm">
    <h1 class="text-xl font-semibold text-center mb-6 text-primary-dark">
      Login KRS Online
    </h1>

    <?php if ($error): ?>
      <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form action="proses_login.php" method="POST" class="space-y-4">
      <div>
        <label class="text-sm text-slate-600">Email</label>
        <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
          class="w-full mt-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
      </div>

      <div>
        <label class="text-sm text-slate-600">Password</label>
        <input type="password" name="password" required
          class="w-full mt-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
      </div>

      <button type="submit" class="w-full bg-primary text-white py-2 rounded-lg hover:bg-primary-dark transition">
        Login
      </button>
    </form>

    
  </div>

</body>

</html>