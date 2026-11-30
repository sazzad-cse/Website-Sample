<?php
require_once __DIR__ . '/db.php';

// Require login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.html');
    exit;
}

$isAdmin = (($_SESSION['role'] ?? '') === 'admin');
$allowedPages = ['home', 'about', 'code_c', 'code_cpp', 'code_php', 'code_html'];
if ($isAdmin) {
    $allowedPages[] = 'users';
}

$page = $_GET['page'] ?? 'home';
if (!in_array($page, $allowedPages, true)) {
    $page = 'home';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WP3 | Web-Programming</title>
  <link rel="stylesheet" href="style.css" />
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

  <header class="site-container top-header">
    <a href="main.php?page=home" class="brand-logo" data-page="home">
      <span class="brand-wp">WP3</span>
      <span class="brand-sub">Web-Programming</span>
    </a>

    <div class="search-box-wrap">
      <form id="searchForm" class="search-bar" autocomplete="off">
        <input type="text" id="searchInput" placeholder="Search code, PHP, C++, HTML, news..." />
        <button type="submit" class="search-btn" aria-label="Search">&#128269;</button>
      </form>
      <div id="searchResults" class="search-results"></div>
    </div>
  </header>

  <nav class="main-nav">
    <div class="site-container nav-inner">
      <ul class="nav-list">
        <li class="nav-item">
          <a href="main.php?page=home" class="nav-link <?= $page === 'home' ? 'active' : '' ?>" data-page="home">Home</a>
        </li>
        <li class="nav-item">
          <a href="main.php?page=about" class="nav-link <?= $page === 'about' ? 'active' : '' ?>" data-page="about">About</a>
        </li>
        <li class="nav-item dropdown">
          <a href="#" class="nav-link dropdown-toggle <?= str_starts_with($page, 'code_') ? 'active' : '' ?>">Code &#9662;</a>
          <ul class="dropdown-menu">
            <li><a href="main.php?page=code_c" data-page="code_c">C</a></li>
            <li><a href="main.php?page=code_cpp" data-page="code_cpp">C++</a></li>
            <li><a href="main.php?page=code_php" data-page="code_php">PHP</a></li>
            <li><a href="main.php?page=code_html" data-page="code_html">HTML</a></li>
          </ul>
        </li>
        <?php if ($isAdmin): ?>
          <li class="nav-item">
            <a href="main.php?page=users" class="nav-link <?= $page === 'users' ? 'active' : '' ?>" data-page="users">Users</a>
          </li>
        <?php endif; ?>
      </ul>

      <div class="user-badge">
        <span>
          Hi, <?= htmlspecialchars($_SESSION['user_name']) ?>
          <span class="role-badge <?= $isAdmin ? 'role-admin' : 'role-user' ?>">
            <?= $isAdmin ? 'ADMIN' : 'USER' ?>
          </span>
        </span>
        <a href="logout.php" class="logout-link">Logout</a>
      </div>
    </div>
  </nav>

  <main id="page-content" class="site-container">
    <?php include __DIR__ . "/pages/{$page}.php"; ?>
  </main>

  <footer class="site-container site-footer">
    WP3 — Web-Programming Portal &copy; <?= date('Y') ?>
  </footer>

  <script src="app.js"></script>
</body>
</html>