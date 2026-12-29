<?php

session_start();
require './db.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $conn->prepare(
       'SELECT u.nom, u.prenom, u.email, u.date_creation,
           f.nom_formation,
           (SELECT MAX(c.historique) FROM connexion c WHERE c.user_id = u.id) AS derniere_connexion
    FROM users u
    JOIN formation f ON f.id = u.formation_id
    WHERE u.id = ?'
);

$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Espace Membre — Dashboard</title>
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
    }

    /* ===== TOP NAVBAR ===== */
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 68px;
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      box-shadow: 0 4px 20px -6px rgba(0, 20, 40, 0.08), 0 1px 0 rgba(255, 255, 255, 0.6) inset;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 1.5rem;
      z-index: 1000;
    }

    .navbar-left {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .burger {
      width: 42px;
      height: 42px;
      border: none;
      background: rgba(230, 240, 250, 0.7);
      border-radius: 1rem;
      cursor: pointer;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 5px;
      transition: 0.2s;
    }

    .burger:hover {
      background: #d4e0ec;
    }

    .burger span {
      display: block;
      width: 18px;
      height: 2px;
      background: #1d3b5c;
      border-radius: 2px;
      transition: 0.2s;
    }

    .brand {
      font-size: 1.1rem;
      font-weight: 600;
      color: #1d2b3f;
      letter-spacing: -0.2px;
    }

    .brand span {
      color: #7a9fcf;
    }

    .navbar-right {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #1d3b5c;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
      font-size: 0.9rem;
      cursor: pointer;
      box-shadow: 0 6px 14px rgba(20, 60, 100, 0.25);
    }

    .user-name {
      font-size: 0.85rem;
      font-weight: 500;
      color: #3f5265;
      display: none;
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
      position: fixed;
      top: 68px;
      left: 0;
      bottom: 0;
      width: 260px;
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      box-shadow: 4px 0 20px -10px rgba(0, 20, 40, 0.15);
      padding: 1.2rem 0.8rem;
      display: flex;
      flex-direction: column;
      gap: 0.3rem;
      transform: translateX(-100%);
      transition: transform 0.25s ease;
      z-index: 900;
    }

    .sidebar.open {
      transform: translateX(0);
    }

    .nav-link {
      display: flex;
      align-items: center;
      gap: 0.8rem;
      padding: 0.8rem 1rem;
      border-radius: 1rem;
      color: #4a5b6e;
      font-size: 0.9rem;
      font-weight: 500;
      text-decoration: none;
      transition: 0.2s;
    }

    .nav-link:hover {
      background: rgba(230, 240, 250, 0.9);
      color: #1d3b5c;
    }

    .nav-link.active {
      background: #1d3b5c;
      color: #fff;
      box-shadow: 0 8px 16px -6px rgba(20, 60, 100, 0.3);
    }

    .nav-link .icon {
      width: 20px;
      text-align: center;
      font-size: 1rem;
    }

    .sidebar-footer {
      margin-top: auto;
      padding: 0.8rem 0.5rem 0.2rem;
      border-top: 1px solid #e6f0fa;
      font-size: 0.75rem;
      color: #8a9db3;
      text-align: center;
    }

    /* ===== MAIN CONTENT ===== */
    .main {
      margin-top: 68px;
      padding: 2rem 1.5rem;
      transition: margin-left 0.25s ease;
    }

    .page-title {
      font-size: 1.5rem;
      font-weight: 600;
      color: #1d2b3f;
      margin-bottom: 0.3rem;
    }

    .page-subtitle {
      font-size: 0.88rem;
      color: #5b6f83;
      margin-bottom: 1.8rem;
    }

    .stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 1rem;
      margin-bottom: 1.8rem;
    }

    .stat-card {
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(8px);
      border-radius: 1.5rem;
      padding: 1.3rem 1.4rem;
      box-shadow: 0 15px 30px -12px rgba(0, 20, 40, 0.12), 0 0 0 1px rgba(255, 255, 255, 0.6) inset;
    }

    .stat-label {
      font-size: 0.78rem;
      font-weight: 500;
      color: #7a8fa3;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      margin-bottom: 0.4rem;
    }

    .stat-value {
      font-size: 1.6rem;
      font-weight: 600;
      color: #1d2b3f;
    }

    .panel {
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(8px);
      border-radius: 2rem;
      padding: 1.6rem 1.8rem;
      box-shadow: 0 25px 45px -14px rgba(0, 20, 40, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.6) inset;
    }

    .panel h2 {
      font-size: 1.05rem;
      font-weight: 600;
      color: #1d2b3f;
      margin-bottom: 1rem;
    }

    .activity-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 0.7rem;
    }

    .activity-list li {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.7rem 0.9rem;
      background: rgba(230, 240, 250, 0.5);
      border-radius: 1rem;
      font-size: 0.85rem;
      color: #3f5265;
    }

    .activity-list li span:last-child {
      font-size: 0.75rem;
      color: #8a9db3;
    }

    /* ===== OVERLAY (mobile) ===== */
    .overlay {
      position: fixed;
      inset: 0;
      background: rgba(15, 30, 45, 0.25);
      backdrop-filter: blur(2px);
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.25s ease;
      z-index: 800;
    }

    .overlay.active {
      opacity: 1;
      pointer-events: auto;
    }

    /* ===== RESPONSIVE ===== */
    @media (min-width: 900px) {
      .sidebar {
        transform: translateX(0);
      }
      .main {
        margin-left: 260px;
      }
      .burger {
        display: none;
      }
      .user-name {
        display: block;
      }
      .overlay {
        display: none;
      }
    }

    @media (max-width: 480px) {
      .navbar {
        padding: 0 1rem;
      }
      .main {
        padding: 1.5rem 1rem;
      }
      .panel {
        padding: 1.2rem 1.2rem;
      }
    }
  </style>
</head>
<body>

  <!-- ===== NAVBAR ===== -->
  <header class="navbar">
    <div class="navbar-left">
      <button class="burger" id="burgerBtn" aria-label="Menu">
        <span></span>
        <span></span>
        <span></span>
      </button>
      <div class="brand">Espace<span>Membre</span></div>
    </div>
    <div class="navbar-right">
      <span class="user-name"><?= htmlspecialchars($_SESSION['prenom'].' '.$_SESSION['nom']) ?></span>
    </div>
  </header>

  <!-- ===== SIDEBAR ===== -->
  <aside class="sidebar" id="sidebar">
    <a href="./dashboard.php" class="nav-link active">
      <span class="icon">🏠</span> Tableau de bord
    </a>
    <a href="./profile.php" class="nav-link">
      <span class="icon">👤</span> Mon profil
    </a>
    <a href="#" class="nav-link">
      <span class="icon">📚</span> Mes formations
    </a>
    <a href="#" class="nav-link">
      <span class="icon">⚙️</span> Paramètres
    </a>
    <a href="./logout.php" class="nav-link">
      <span class="icon">🚪</span> Déconnexion
    </a>
    <div class="sidebar-footer">Espace Membre v1.0</div>
  </aside>

  <!-- ===== OVERLAY ===== -->
  <div class="overlay" id="overlay"></div>

  <!-- ===== MAIN ===== -->
  <main class="main">
    <h1 class="page-title">Tableau de bord</h1>
    <p class="page-subtitle">Bienvenue, <?= htmlspecialchars($_SESSION['prenom'].' '.$_SESSION['nom']) ?> . Voici un aperçu de votre espace.</p>

    <div class="stats">
      <div class="stat-card">
        <div class="stat-label">Formation</div>
        <div class="stat-value"><?= htmlspecialchars($user['nom_formation']) ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Modules terminés</div>
        <div class="stat-value">4</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Progression</div>
        <div class="stat-value">68%</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Dernière connexion</div>
        <div class="stat-value" style="font-size:1rem;"><?= $user['derniere_connexion'] ? date('d/m/Y H:i', strtotime($user['derniere_connexion'])) : '—' ?>
      </div>
    </div>
    </div>
    <div class="panel">
      <h2>Activité récente</h2>
      <ul class="activity-list">
        <li><span>Connexion à l'espace membre</span><span>Il y a 2 min</span></li>
        <li><span>Module « HTML & CSS » terminé</span><span>Hier</span></li>
        <li><span>Profil mis à jour</span><span>28 déc.</span></li>
        <li><span>Inscription à la formation Développement web</span><span>26 déc.</span></li>
      </ul>
    </div>
  </main>

  <script>
    const burger = document.getElementById('burgerBtn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    function toggleSidebar() {
      sidebar.classList.toggle('open');
      overlay.classList.toggle('active');
    }

    burger.addEventListener('click', toggleSidebar);
    overlay.addEventListener('click', toggleSidebar);

    // Close sidebar when clicking a nav link (mobile)
    document.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', () => {
        if (window.innerWidth < 900) toggleSidebar();
      });
    });

    // Reset sidebar state on resize to desktop
    window.addEventListener('resize', () => {
      if (window.innerWidth >= 900) {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
      }
    });
  </script>
</body>
</html>