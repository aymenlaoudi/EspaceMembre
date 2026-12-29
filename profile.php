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
  <title>Espace Membre — Mon profil</title>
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
      position: fixed; top: 0; left: 0; right: 0; height: 68px;
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
      box-shadow: 0 4px 20px -6px rgba(0, 20, 40, 0.08), 0 1px 0 rgba(255, 255, 255, 0.6) inset;
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 1.5rem; z-index: 1000;
    }
    .navbar-left { display: flex; align-items: center; gap: 1rem; }
    .burger {
      width: 42px; height: 42px; border: none;
      background: rgba(230, 240, 250, 0.7); border-radius: 1rem;
      cursor: pointer; display: flex; flex-direction: column;
      align-items: center; justify-content: center; gap: 5px; transition: 0.2s;
    }
    .burger:hover { background: #d4e0ec; }
    .burger span { display: block; width: 18px; height: 2px; background: #1d3b5c; border-radius: 2px; }
    .brand { font-size: 1.1rem; font-weight: 600; color: #1d2b3f; }
    .brand span { color: #7a9fcf; }
    .navbar-right { display: flex; align-items: center; gap: 1rem; }
    .avatar {
      width: 40px; height: 40px; border-radius: 50%;
      background: #1d3b5c; color: #fff; display: flex;
      align-items: center; justify-content: center;
      font-weight: 600; font-size: 0.9rem;
      box-shadow: 0 6px 14px rgba(20, 60, 100, 0.25);
    }
    .user-name { font-size: 0.85rem; font-weight: 500; color: #3f5265; display: none; }

    /* ===== SIDEBAR ===== */
    .sidebar {
      position: fixed; top: 68px; left: 0; bottom: 0; width: 260px;
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
      box-shadow: 4px 0 20px -10px rgba(0, 20, 40, 0.15);
      padding: 1.2rem 0.8rem; display: flex; flex-direction: column;
      gap: 0.3rem; transform: translateX(-100%); transition: transform 0.25s ease; z-index: 900;
    }
    .sidebar.open { transform: translateX(0); }
    .nav-link {
      display: flex; align-items: center; gap: 0.8rem;
      padding: 0.8rem 1rem; border-radius: 1rem; color: #4a5b6e;
      font-size: 0.9rem; font-weight: 500; text-decoration: none; transition: 0.2s;
    }
    .nav-link:hover { background: rgba(230, 240, 250, 0.9); color: #1d3b5c; }
    .nav-link.active {
      background: #1d3b5c; color: #fff;
      box-shadow: 0 8px 16px -6px rgba(20, 60, 100, 0.3);
    }
    .nav-link .icon { width: 20px; text-align: center; font-size: 1rem; }
    .sidebar-footer {
      margin-top: auto; padding: 0.8rem 0.5rem 0.2rem;
      border-top: 1px solid #e6f0fa; font-size: 0.75rem;
      color: #8a9db3; text-align: center;
    }

    /* ===== MAIN ===== */
    .main { margin-top: 68px; padding: 2rem 1.5rem; transition: margin-left 0.25s ease; }
    .page-title { font-size: 1.5rem; font-weight: 600; color: #1d2b3f; margin-bottom: 0.3rem; }
    .page-subtitle { font-size: 0.88rem; color: #5b6f83; margin-bottom: 1.8rem; }

    /* ===== PROFILE CARD ===== */
    .profile-card {
      background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px);
      border-radius: 2rem; padding: 2rem 1.8rem;
      box-shadow: 0 25px 45px -14px rgba(0, 20, 40, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.6) inset;
      max-width: 540px;
    }
    .profile-card .form { display: flex; flex-direction: column; gap: 1rem; }
    .input-group { display: flex; flex-direction: column; gap: 0.3rem; }
    .input-group label {
      font-size: 0.8rem; font-weight: 500; color: #3f5265; padding-left: 0.25rem;
    }
    .input-group input,
    .input-group select {
      font-family: 'Inter', sans-serif;
      padding: 0.9rem 1.2rem; border: 1.5px solid #d4e0ec;
      border-radius: 1.5rem; background: white; font-size: 0.95rem;
      transition: 0.2s; outline: none; color: #1a2a3a; width: 100%;
    }
    .input-group input[readonly],
    .input-group select:disabled {
      background: #f6f9fc; color: #5b6f83; cursor: default; border-color: #e3edf5;
    }
    .input-group select {
      appearance: none; -webkit-appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%237a9fcf' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
      background-repeat: no-repeat; background-position: right 1.2rem center;
      background-size: 1rem; cursor: pointer;
    }
    .input-group input:focus,
    .input-group select:focus {
      border-color: #7a9fcf; box-shadow: 0 0 0 4px rgba(122, 159, 207, 0.15);
    }

    .meta {
      background: rgba(230, 240, 250, 0.6); border: 1px solid #d4e0ec;
      border-radius: 1rem; padding: 0.75rem 1rem; font-size: 0.82rem;
      color: #4a5b6e; display: flex; align-items: center; gap: 0.5rem;
    }
    .meta strong { color: #1d2b3f; font-weight: 600; }

    .actions { display: flex; flex-direction: column; gap: 0.7rem; margin-top: 0.4rem; }

    .btn-primary {
      font-family: 'Inter', sans-serif; background: #1d3b5c; color: white;
      border: none; padding: 0.9rem; font-size: 1rem; font-weight: 600;
      border-radius: 3rem; cursor: pointer; transition: all 0.2s;
      box-shadow: 0 10px 18px -6px rgba(20, 60, 100, 0.25);
      text-align: center; width: 100%;
    }
    .btn-primary:hover { background: #143049; transform: scale(1.01); }

    .btn-secondary {
      font-family: 'Inter', sans-serif; background: transparent; color: #1d3b5c;
      border: 1.5px solid #d4e0ec; padding: 0.9rem; font-size: 0.95rem;
      font-weight: 500; border-radius: 3rem; cursor: pointer;
      transition: 0.2s; text-align: center; width: 100%;
    }
    .btn-secondary:hover { background: #e6f0fa; border-color: #b7cce4; }

    .hidden { display: none !important; }

    /* ===== OVERLAY ===== */
    .overlay {
      position: fixed; inset: 0; background: rgba(15, 30, 45, 0.25);
      backdrop-filter: blur(2px); opacity: 0; pointer-events: none;
      transition: opacity 0.25s ease; z-index: 800;
    }
    .overlay.active { opacity: 1; pointer-events: auto; }

    /* ===== RESPONSIVE ===== */
    @media (min-width: 900px) {
      .sidebar { transform: translateX(0); }
      .main { margin-left: 260px; }
      .burger { display: none; }
      .user-name { display: block; }
      .overlay { display: none; }
    }
    @media (max-width: 480px) {
      .navbar { padding: 0 1rem; }
      .main { padding: 1.5rem 1rem; }
      .profile-card { padding: 1.2rem; }
    }
  </style>
</head>
<body>

  <!-- ===== NAVBAR ===== -->
  <header class="navbar">
    <div class="navbar-left">
      <button class="burger" id="burgerBtn" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
      <div class="brand">Espace<span>Membre</span></div>
    </div>
    <div class="navbar-right">
      <span class="user-name"><?= htmlspecialchars($_SESSION['prenom'].' '.$_SESSION['nom']) ?></span>
    </div>
  </header>

  <!-- ===== SIDEBAR ===== -->
  <aside class="sidebar" id="sidebar">
    <a href="./dashboard.php" class="nav-link">
      <span class="icon">🏠</span> Tableau de bord
    </a>
    <a href="./profile.php" class="nav-link active">
      <span class="icon">👤</span> Mon profil
    </a>
    <a href="#" class="nav-link">
      <span class="icon">📚</span> Mes formations
    </a>
    <a href="#" class="nav-link">
      <span class="icon">⚙️</span> Paramètres
    </a>
    <a href="index.php" class="nav-link">
      <span class="icon">🚪</span> Déconnexion
    </a>
    <div class="sidebar-footer">Espace Membre v1.0</div>
  </aside>

  <!-- ===== OVERLAY ===== -->
  <div class="overlay" id="overlay"></div>

  <!-- ===== MAIN ===== -->
  <main class="main">
    <h1 class="page-title">Mon profil</h1>
    <p class="page-subtitle">Consultez et mettez à jour vos informations personnelles.</p>

    <div class="profile-card">
  <form class="form" action="#" method="post" id="profileForm">
    <div class="input-group">
      <label for="prenom">Prénom</label>
      <input type="text" id="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" readonly>
    </div>

    <div class="input-group">
      <label for="nom">Nom</label>
      <input type="text" id="nom" value="<?= htmlspecialchars($user['nom']) ?>" readonly>
    </div>

    <div class="input-group">
      <label for="email">Email</label>
      <input type="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>
    </div>

    <div class="input-group">
      <label for="formation">Formation</label>
      <select id="formation" disabled>
        <option selected><?= htmlspecialchars($user['nom_formation']) ?></option>
      </select>
    </div>

    <div class="meta">
      <span>📅</span>
      <span>Membre depuis : <strong><?= date('d/m/Y', strtotime($user['date_creation'])) ?></strong></span>
    </div>

    <div class="actions">
      <button type="button" class="btn-primary" id="editBtn">Modifier</button>
      <button type="submit" class="btn-primary hidden" id="saveBtn">Enregistrer</button>
      <button type="reset" class="btn-secondary hidden" id="cancelBtn">Annuler</button>
    </div>
  </form>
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

    document.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', () => {
        if (window.innerWidth < 900) toggleSidebar();
      });
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth >= 900) {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
      }
    });

    /* Profile edit toggle */
    const editBtn   = document.getElementById('editBtn');
    const saveBtn   = document.getElementById('saveBtn');
    const cancelBtn = document.getElementById('cancelBtn');
    const fields    = document.querySelectorAll('#profileForm input, #profileForm select');

    editBtn.addEventListener('click', () => {
      fields.forEach(f => {
        f.removeAttribute('readonly');
        f.disabled = false;
      });
      editBtn.classList.add('hidden');
      saveBtn.classList.remove('hidden');
      cancelBtn.classList.remove('hidden');
    });

    cancelBtn.addEventListener('click', () => {
      // reset to initial read-only state
      fields.forEach(f => {
        if (f.tagName === 'SELECT') {
          f.disabled = true;
        } else {
          f.setAttribute('readonly', true);
        }
      });
      editBtn.classList.remove('hidden');
      saveBtn.classList.add('hidden');
      cancelBtn.classList.add('hidden');
    });
  </script>
</body>
</html>