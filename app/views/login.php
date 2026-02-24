<?php
// login.php
session_start();

// If already logged in → redirect
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Very basic example validation (in real project use proper auth + hashing!)
    if ($email === 'test@fitnessgym.com' && $password === 'password123') {
        $_SESSION['user_id']   = 1001;
        $_SESSION['username']  = 'Demo Member';
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FitnessGym - Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    :root {
      --primary: #f39c12;
      --primary-dark: #e67e22;
      --dark: #222;
      --gray: #444;
      --light: #f8f9fa;
    }
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #1a1a1a, #2c2c2c);
      color: #fff;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .login-container {
      background: rgba(255,255,255,0.05);
      backdrop-filter: blur(10px);
      border-radius: 16px;
      border: 1px solid rgba(255,255,255,0.1);
      padding: 40px;
      width: 100%;
      max-width: 420px;
      box-shadow: 0 20px 50px rgba(0,0,0,0.6);
    }
    .logo h1 { color: var(--primary); text-align:center; font-size:2.6rem; margin-bottom:1.8rem; }
    h2 { text-align:center; margin-bottom:2rem; color:#eee; }
    .form-group { margin-bottom:1.6rem; }
    label { display:block; margin-bottom:0.5rem; color:#ccc; }
    input {
      width:100%; padding:14px; border:1px solid #555; border-radius:8px;
      background:#333; color:white; font-size:1rem;
    }
    input:focus { outline:none; border-color:var(--primary); box-shadow:0 0 0 3px rgba(243,156,18,0.25); }
    .btn {
      width:100%; padding:14px; background:var(--primary); color:white;
      border:none; border-radius:8px; font-size:1.05rem; font-weight:600; cursor:pointer;
    }
    .btn:hover { background:var(--primary-dark); }
    .error { color:#ff6b6b; text-align:center; margin:1rem 0; }
  </style>
</head>
<body>

  <div class="login-container">
    <div class="logo">
      <h1>FITNESSGYM</h1>
    </div>

    <h2>Member Login</h2>

    <?php if ($error): ?>
      <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="yourname@example.com" required value="test@fitnessgym.com">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required value="password123">
      </div>

      <button type="submit" class="btn">Login</button>
    </form>

    <div style="text-align:center; margin-top:1.5rem; color:#aaa; font-size:0.9rem;">
      <a href="#" style="color:var(--primary);">Forgot your password?</a>
    </div>

    <div style="text-align:center; margin-top:2rem; color:#bbb;">
      Don't have an account? <a href="#" style="color:var(--primary);">Sign Up</a>
    </div>
  </div>

</body>
</html>