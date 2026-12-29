<?php

session_start();
require 'db.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Espace Membre — Home</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600&display=swap" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background: linear-gradient(145deg, #f6f9fc 0%, #e9f1f8 100%);
      min-height: 100vh;
      color: #1a2a3a;
      padding: 1.5rem;
    }

    /* ===== NAVBAR ===== */
    .navbar {
      max-width: 1100px;
      margin: 0 auto 2.5rem;
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-radius: 2rem;
      box-shadow: 0 15px 30px -12px rgba(0, 20, 40, 0.12), 0 0 0 1px rgba(255, 255, 255, 0.6) inset;
      padding: 0.9rem 1.8rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .brand {
      font-size: 1.1rem;
      font-weight: 600;
      color: #1d2b3f;
    }

    .brand span {
      color: #7a9fcf;
    }

    .nav-actions {
      display: flex;
      gap: 0.6rem;
    }

    .btn-outline {
      font-family: 'Inter', sans-serif;
      background: transparent;
      color: #1d3b5c;
      border: 1.5px solid #d4e0ec;
      padding: 0.55rem 1.3rem;
      font-size: 0.85rem;
      font-weight: 500;
      border-radius: 3rem;
      text-decoration: none;
      transition: 0.2s;
    }

    .btn-outline:hover {
      background: #e6f0fa;
      border-color: #b7cce4;
    }

    .btn-sm {
      font-family: 'Inter', sans-serif;
      background: #1d3b5c;
      color: white;
      border: none;
      padding: 0.55rem 1.3rem;
      font-size: 0.85rem;
      font-weight: 600;
      border-radius: 3rem;
      text-decoration: none;
      transition: 0.2s;
      box-shadow: 0 8px 14px -6px rgba(20, 60, 100, 0.25);
    }

    .btn-sm:hover {
      background: #143049;
    }

    /* ===== HERO ===== */
    .hero {
      max-width: 1100px;
      margin: 0 auto;
      background: rgba(255, 255, 255, 0.75);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border-radius: 2.5rem;
      box-shadow: 0 30px 55px -18px rgba(0, 20, 40, 0.25), 0 0 0 1px rgba(255, 255, 255, 0.7) inset;
      padding: 3.5rem 2.5rem;
      text-align: center;
    }

    .hero .badge {
      display: inline-block;
      background: rgba(29, 59, 92, 0.08);
      color: #1d3b5c;
      font-size: 0.75rem;
      font-weight: 600;
      letter-spacing: 0.5px;
      padding: 0.4rem 1rem;
      border-radius: 2rem;
      margin-bottom: 1.2rem;
      text-transform: uppercase;
    }

    .hero h1 {
      font-size: 2.6rem;
      font-weight: 600;
      color: #1d2b3f;
      line-height: 1.15;
      letter-spacing: -0.8px;
      margin-bottom: 1rem;
    }

    .hero h1 span {
      color: #7a9fcf;
    }

    .hero p {
      font-size: 1rem;
      color: #5b6f83;
      max-width: 480px;
      margin: 0 auto 2rem;
      line-height: 1.6;
    }

    .hero-buttons {
      display: flex;
      gap: 0.8rem;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn-primary-lg {
      font-family: 'Inter', sans-serif;
      background: #1d3b5c;
      color: white;
      border: none;
      padding: 0.95rem 2.2rem;
      font-size: 1rem;
      font-weight: 600;
      border-radius: 3rem;
      text-decoration: none;
      transition: 0.2s;
      box-shadow: 0 12px 22px -8px rgba(20, 60, 100, 0.35);
    }

    .btn-primary-lg:hover {
      background: #143049;
      transform: scale(1.02);
    }

    .btn-secondary-lg {
      font-family: 'Inter', sans-serif;
      background: transparent;
      color: #1d3b5c;
      border: 1.5px solid #d4e0ec;
      padding: 0.95rem 2.2rem;
      font-size: 1rem;
      font-weight: 500;
      border-radius: 3rem;
      text-decoration: none;
      transition: 0.2s;
    }

    .btn-secondary-lg:hover {
      background: #e6f0fa;
      border-color: #b7cce4;
    }

    /* ===== FEATURES ===== */
    .features {
      max-width: 1100px;
      margin: 2.5rem auto 0;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 1.2rem;
    }

    .feature-card {
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(10px);
      border-radius: 1.8rem;
      padding: 1.6rem 1.5rem;
      box-shadow: 0 15px 30px -14px rgba(0, 20, 40, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.6) inset;
      text-align: left;
    }

    .feature-icon {
      font-size: 1.5rem;
      margin-bottom: 0.7rem;
    }

    .feature-card h3 {
      font-size: 0.95rem;
      font-weight: 600;
      color: #1d2b3f;
      margin-bottom: 0.35rem;
    }

    .feature-card p {
      font-size: 0.82rem;
      color: #5b6f83;
      line-height: 1.5;
    }

    /* ===== FOOTER ===== */
    .footer {
      max-width: 1100px;
      margin: 2.5rem auto 0;
      text-align: center;
      font-size: 0.78rem;
      color: #8a9db3;
    }

    @media (max-width: 700px) {
      .hero { padding: 2.5rem 1.5rem; }
      .hero h1 { font-size: 2rem; }
      .navbar { padding: 0.8rem 1.2rem; }
    }

    @media (max-width: 480px) {
      .hero { padding: 2rem 1.2rem; border-radius: 2rem; }
      .hero h1 { font-size: 1.7rem; }
      .btn-primary-lg,
      .btn-secondary-lg { width: 100%; text-align: center; }
      .brand { font-size: 0.95rem; }
      .nav-actions .btn-outline { display: none; } /* keep only Sign up on very small screens */
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <header class="navbar">
    <div class="brand">Espace<span>Membre</span></div>
    <div class="nav-actions">
      <a href="login.php" class="btn-outline">Log in</a>
      <a href="register.php" class="btn-sm">Sign up</a>
    </div>
  </header>

  <!-- HERO -->
  <section class="hero">
    <span class="badge">Espace Membre</span>
    <h1>Your space,<br><span>simplified.</span></h1>
    <p>Join a modern member space where you can manage your profile, track your formations, and access everything in one clean place.</p>
    <div class="hero-buttons">
      <a href="register.php" class="btn-primary-lg">Create account</a>
      <a href="login.php" class="btn-secondary-lg">Sign in</a>
    </div>
  </section>

  <!-- FEATURES -->
  <section class="features">
    <div class="feature-card">
      <div class="feature-icon">👤</div>
      <h3>Personal profile</h3>
      <p>Keep your information up to date in a clean, simple profile page.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon">📚</div>
      <h3>Formations</h3>
      <p>Choose from Développement web, Design graphique, Data or Cybersécurité.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon">🔒</div>
      <h3>Secure access</h3>
      <p>Your account is protected with a secure login and session management.</p>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    © 2026 Espace Membre — All rights reserved.
  </footer>

</body>
</html>