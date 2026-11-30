<?php
require_once __DIR__ . '/../db.php';
$isAdmin = (($_SESSION['role'] ?? '') === 'admin');
$newsList = $conn->query("SELECT * FROM news ORDER BY id DESC");
?>

<!-- Code Related Slideshow -->
<section class="slideshow-container">
  <div class="slide active-slide">
    <div class="slide-text">
      <h2>Dynamic Server-Side PHP</h2>
      <p>Build secure, database-driven web applications that render customized HTML directly from the server.</p>
      <a href="main.php?page=code_php" class="read-more-btn" data-page="code_php">Explore PHP Code</a>
    </div>
    <pre class="slide-code"><code>&lt;?php
$topics = ["HTML", "CSS", "PHP", "AJAX"];
foreach ($topics as $t) {
    echo "Learning: $t\n";
}
?&gt;</code></pre>
  </div>

  <div class="slide">
    <div class="slide-text">
      <h2>Smooth Updates with jQuery &amp; AJAX</h2>
      <p>Fetch server responses in the background and update page sections seamlessly without full reloads.</p>
      <a href="main.php?page=about" class="read-more-btn" data-page="about">How It Works</a>
    </div>
    <pre class="slide-code"><code>$.ajax({
  url: "search.php",
  data: { q: "PHP" },
  success: (res) =&gt; console.log(res)
});</code></pre>
  </div>

  <div class="slide">
    <div class="slide-text">
      <h2>Structured Logic in C &amp; C++</h2>
      <p>Master memory control, pointers, and object-oriented programming fundamentals with clean examples.</p>
      <a href="main.php?page=code_cpp" class="read-more-btn" data-page="code_cpp">Explore C++ Code</a>
    </div>
    <pre class="slide-code"><code>#include &lt;iostream&gt;
using namespace std;

int main() {
    cout &lt;&lt; "Welcome to WP3 Portal!" &lt;&lt; endl;
    return 0;
}</code></pre>
  </div>

  <button class="slide-nav slide-prev" aria-label="Previous slide">&#10094;</button>
  <button class="slide-nav slide-next" aria-label="Next slide">&#10095;</button>

  <div class="slide-dots">
    <span class="slide-dot active"></span>
    <span class="slide-dot"></span>
    <span class="slide-dot"></span>
  </div>
</section>

<?php if ($isAdmin): ?>
  <!-- Admin-Only: Add News Article Form -->
  <section class="page-card admin-news-panel">
    <h2>Admin Panel — Add Code News</h2>
    <form id="addNewsForm" enctype="multipart/form-data">
      <div class="form-group">
        <label for="newsTitle">News Title:</label>
        <input type="text" id="newsTitle" name="title" placeholder="e.g., Java 24 Feature Release" required />
      </div>

      <div class="form-group">
        <label for="newsSummary">Main Paragraph:</label>
        <textarea id="newsSummary" name="summary" rows="3" placeholder="Write the main news paragraph..." required></textarea>
      </div>

      <div class="form-group">
        <label for="newsExtra">Extra "Read More" Paragraph (Optional):</label>
        <textarea id="newsExtra" name="extra_content" rows="2" placeholder="Additional details revealed when clicking Read More..."></textarea>
      </div>

      <div class="form-group">
        <label for="newsImage">Picture (JPG, PNG, WEBP, GIF):</label>
        <input type="file" id="newsImage" name="news_image" accept=".jpg,.jpeg,.png,.gif,.webp" />
      </div>

      <button type="submit" class="btn-primary" style="max-width: 240px;">Publish News</button>
      <div id="newsStatus" class="upload-status"></div>
    </form>
  </section>
<?php endif; ?>

<!-- Dynamic News Articles from MySQL -->
<?php
$index = 0;
while ($article = $newsList->fetch_assoc()):
    $isReverse = ($index % 2 === 1);
    $index++;
?>
  <section class="article-row <?= $isReverse ? 'reverse' : '' ?>">
    <?php ob_start(); ?>
      <div class="article-media">
        <?php if (!empty($article['image_path'])): ?>
          <img src="<?= htmlspecialchars($article['image_path']) ?>" alt="<?= htmlspecialchars($article['title']) ?>" />
        <?php else: ?>
          <svg viewBox="0 0 360 220" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="WP3 Code News">
            <rect width="360" height="220" rx="12" fill="#070d1d" />
            <rect x="24" y="24" width="312" height="172" rx="10" fill="#0f172a" stroke="#2563eb" stroke-width="2" />
            <text x="180" y="96" text-anchor="middle" fill="#38bdf8" font-family="Segoe UI, sans-serif" font-weight="800" font-size="34">WP3 NEWS</text>
            <text x="180" y="132" text-anchor="middle" fill="#94a3b8" font-family="monospace" font-size="13">&lt;/&gt; CODE &amp; SECURITY BRIEF</text>
          </svg>
        <?php endif; ?>
      </div>
    <?php $mediaHtml = ob_get_clean(); ?>

    <?php if ($isReverse) echo $mediaHtml; ?>

    <div class="article-text">
      <h2><?= htmlspecialchars($article['title']) ?></h2>
      <p><?= nl2br(htmlspecialchars($article['summary'])) ?></p>

      <?php if (!empty(trim($article['extra_content']))): ?>
        <div class="extra-content">
          <p><?= nl2br(htmlspecialchars($article['extra_content'])) ?></p>
        </div>
        <button type="button" class="read-more-btn" data-toggle="more">Read More</button>
      <?php endif; ?>

      <?php if ($isAdmin): ?>
        <button type="button" class="btn-danger delete-news-btn" data-id="<?= (int)$article['id'] ?>">Delete News</button>
      <?php endif; ?>
    </div>

    <?php if (!$isReverse) echo $mediaHtml; ?>
  </section>
<?php endwhile; ?>