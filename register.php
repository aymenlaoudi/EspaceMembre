<?php
session_start();
require './db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    // formation option value -> database id
    $formations = [
        'developpement-web' => 1,
        'design-graphique'  => 2,
        'data'              => 3,
        'cybersecurite'     => 4
    ];
    $formation_id = $formations[$_POST['formation']];

    // split full name into nom + prenom
    $parts  = explode(' ', $name, 2);
    $nom    = $parts[0];
    $prenom = $parts[1] ?? '';

    // simple check
    if ($password == $confirm) {
        $conn->query("INSERT INTO users (nom, prenom, email, password, formation_id, date_creation)
                      VALUES ('$nom', '$prenom', '$email', '$password', '$formation_id', CURDATE())");

        header('Location: login.php');
        exit;
    } else {
        echo "Passwords do not match";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Espace Membre — Register</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600&display=swap" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background: linear-gradient(145deg, #f6f9fc 0%, #e9f1f8 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
    }

    .card {
      position: relative;
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-radius: 2rem;
      box-shadow: 0 25px 45px -10px rgba(0, 20, 40, 0.2), 0 0 0 1px rgba(255, 255, 255, 0.6) inset;
      width: 100%;
      max-width: 480px;
      padding: 2.4rem 2rem 2.2rem;
    }

    /* ===== BACK ARROW ===== */
    .back-home {
      position: absolute;
      top: 1.2rem;
      left: 1.2rem;
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: rgba(230, 240, 250, 0.7);
      display: flex;
      align-items: center;
      justify-content: center;
      color: #1d3b5c;
      text-decoration: none;
      font-size: 1.1rem;
      transition: 0.2s;
      box-shadow: 0 4px 10px -4px rgba(20, 60, 100, 0.15);
    }

    .back-home:hover {
      background: #d4e0ec;
      transform: translateX(-2px);
    }

    .brand {
      text-align: center;
      margin-bottom: 1.8rem;
    }

    .brand .badge {
      display: inline-block;
      background: rgba(29, 59, 92, 0.08);
      color: #1d3b5c;
      font-size: 0.72rem;
      font-weight: 600;
      letter-spacing: 0.5px;
      padding: 0.35rem 0.9rem;
      border-radius: 2rem;
      margin-bottom: 0.7rem;
      text-transform: uppercase;
    }

    .brand h1 {
      font-size: 1.6rem;
      color: #1d2b3f;
      font-weight: 600;
      letter-spacing: -0.3px;
    }

    .brand p {
      font-size: 0.85rem;
      color: #5b6f83;
      margin-top: 0.35rem;
    }

    .form {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .input-group {
      display: flex;
      flex-direction: column;
      gap: 0.3rem;
    }

    .input-group label {
      font-size: 0.8rem;
      font-weight: 500;
      color: #3f5265;
      padding-left: 0.25rem;
    }

    .input-group input,
    .input-group select {
      font-family: 'Inter', sans-serif;
      padding: 0.9rem 1.2rem;
      border: 1.5px solid #d4e0ec;
      border-radius: 1.5rem;
      background: white;
      font-size: 0.95rem;
      transition: 0.2s;
      outline: none;
      color: #1a2a3a;
      width: 100%;
    }

    .input-group select {
      appearance: none;
      -webkit-appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%237a9fcf' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 1.2rem center;
      background-size: 1rem;
      cursor: pointer;
    }

    .input-group input::placeholder { color: #a7b8c9; }

    .input-group input:focus,
    .input-group select:focus {
      border-color: #7a9fcf;
      box-shadow: 0 0 0 4px rgba(122, 159, 207, 0.15);
    }

    .btn-primary {
      font-family: 'Inter', sans-serif;
      background: #1d3b5c;
      color: white;
      border: none;
      padding: 0.9rem;
      font-size: 1rem;
      font-weight: 600;
      border-radius: 3rem;
      cursor: pointer;
      transition: all 0.2s;
      margin-top: 0.4rem;
      box-shadow: 0 10px 18px -6px rgba(20, 60, 100, 0.25);
    }

    .btn-primary:hover { background: #143049; transform: scale(1.01); }
    .btn-primary:active { transform: scale(0.99); }

    .footer-text {
      text-align: center;
      font-size: 0.85rem;
      color: #5b6f83;
      margin-top: 1rem;
    }

    .footer-text a { color: #1d3b5c; font-weight: 600; text-decoration: none; }
    .footer-text a:hover { text-decoration: underline; }

    @media (max-width: 480px) {
      .card { padding: 1.8rem 1.4rem; border-radius: 1.8rem; }
      .back-home { top: 1rem; left: 1rem; width: 34px; height: 34px; }
    }
  </style>
</head>
<body>
  <div class="card">

    <!-- BACK TO HOME -->
    <a href="index.php" class="back-home" aria-label="Back to home" title="Back to home">←</a>

    <div class="brand">
      <span class="badge">Espace Membre</span>
      <h1>Create account</h1>
      <p>Join the community in a few steps</p>
    </div>

    <form class="form" action="#" method="post">
      <div class="input-group">
        <label for="name">Full name</label>
        <input type="text" id="name" name="name" placeholder="Alex Rivera" autocomplete="name" required>
      </div>

      <div class="input-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="hello@example.com" autocomplete="email" required>
      </div>

      <div class="input-group">
        <label for="formation">Formation</label>
        <select id="formation" name="formation" required>
          <option value="" disabled selected>Choose a formation</option>
          <option value="developpement-web">Développement web</option>
          <option value="design-graphique">Design graphique</option>
          <option value="data">Data</option>
          <option value="cybersecurite">Cybersécurité</option>
        </select>
      </div>

      <div class="input-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Create a password" autocomplete="new-password" required>
      </div>

      <div class="input-group">
        <label for="confirm">Confirm password</label>
        <input type="password" id="confirm" name="confirm" placeholder="Confirm password" autocomplete="off" required>
      </div>

      <button type="submit" class="btn-primary">Create account</button>

      <div class="footer-text">
        Already have an account? <a href="login.php">Sign in</a>
      </div>
    </form>
  </div>
</body>
</html>