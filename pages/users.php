<?php
require_once __DIR__ . '/../db.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    echo '<section class="page-card"><h2>Access Denied</h2><p>Only the Admin can view the registered user list.</p></section>';
    exit;
}

$result = $conn->query("SELECT id, name, email, role, created_at FROM users ORDER BY id ASC");
?>

<section class="page-card">
  <h2>Registered Users List</h2>
  <p style="color: var(--text-muted); margin-bottom: 18px;">
    All accounts stored in the WP3 database (Admin &amp; Verified Users).
  </p>

  <div class="table-wrap">
    <table class="users-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Email</th>
          <th>Role</th>
          <th>Joined</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($u = $result->fetch_assoc()): ?>
          <tr>
            <td><?= (int)$u['id'] ?></td>
            <td><?= htmlspecialchars($u['name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td>
              <span class="role-badge <?= $u['role'] === 'admin' ? 'role-admin' : 'role-user' ?>">
                <?= strtoupper(htmlspecialchars($u['role'])) ?>
              </span>
            </td>
            <td><?= htmlspecialchars($u['created_at']) ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</section>
