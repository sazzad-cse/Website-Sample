<?php
require_once __DIR__ . '/../db.php';
$isAdmin = (($_SESSION['role'] ?? '') === 'admin');

$uploadDir = dirname(__DIR__) . '/uploads/' . $langKey;
$uploadedFiles = [];
if (is_dir($uploadDir)) {
    $files = scandir($uploadDir);
    foreach ($files as $file) {
        if (str_ends_with($file, '.saved.txt')) {
            $uploadedFiles[] = $file;
        }
    }
}
?>

<section class="page-card">
  <h2><?= htmlspecialchars($langTitle) ?> — Basic Code List</h2>
  <p><?= htmlspecialchars($langDesc) ?></p>

  <?php foreach ($examples as $ex): ?>
    <div class="code-snippet-box">
      <div class="code-snippet-header">
        <span><?= htmlspecialchars($ex['title']) ?></span>
        <button type="button" class="copy-btn">Copy</button>
      </div>
      <pre><code><?= htmlspecialchars($ex['code']) ?></code></pre>
    </div>
  <?php endforeach; ?>

  <?php if ($isAdmin): ?>
    <div class="upload-box">
      <h3>Admin: Upload a <?= htmlspecialchars($langTitle) ?> Code File</h3>
      <p style="color:#94a3b8; font-size:0.9rem;">
        Upload a <code>.<?= htmlspecialchars($langKey) ?></code> or <code>.txt</code> file to display it for all users.
      </p>
      <form class="code-upload-form" data-reload-page="code_<?= htmlspecialchars($langKey) ?>" enctype="multipart/form-data">
        <input type="hidden" name="lang" value="<?= htmlspecialchars($langKey) ?>" />
        <div class="upload-row">
          <input type="file" name="code_file" accept=".c,.cpp,.h,.php,.html,.htm,.txt" required />
          <button type="submit" class="read-more-btn">Upload File</button>
        </div>
        <div class="upload-status"></div>
      </form>
    </div>
  <?php endif; ?>

  <?php if (!empty($uploadedFiles)): ?>
    <h3 style="margin-top:28px; color:#38bdf8;">Uploaded <?= htmlspecialchars($langTitle) ?> Files</h3>
    <?php foreach ($uploadedFiles as $savedFile): ?>
      <?php
        $displayName = str_replace('.saved.txt', '', $savedFile);
        $content = file_get_contents($uploadDir . '/' . $savedFile);
      ?>
      <div class="code-snippet-box">
        <div class="code-snippet-header">
          <span><?= htmlspecialchars($displayName) ?></span>
          <button type="button" class="copy-btn">Copy</button>
        </div>
        <pre><code><?= htmlspecialchars($content) ?></code></pre>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</section>