<?php
$page_title = 'Health Blog — PharmaPlus';
$page_desc = 'Expert health tips, medical guides, and wellness articles from PharmaPlus doctors.';
include 'includes/data.php';
include 'includes/head.php';

// Get active category from URL
$active_cat = $_GET['cat'] ?? 'Home';
$filtered = ($active_cat === 'Home')
  ? array_slice($blogs, 1)
  : array_filter($blogs, fn($b) => $b['category'] === $active_cat);
$featured = $blogs[0]; // Hero featured post

// Category color map
$cat_colors = [
  'Chronic Ailments' => '#e74c3c',
  'Home Remedies' => '#27ae60',
  'Lifestyle' => '#e67e22',
  'Wellness' => '#0d9b6b',
  'Health Today' => '#2980b9',
  'Conditions' => '#8e44ad',
  'Founders Desk' => '#c0392b',
  'Research & Insights' => '#16a085',
  'Mental Wellness' => '#9b59b6',
  'Baby Care' => '#3498db',
  "Women's Health" => '#e91e63',
  'Home' => '#0d9b6b',
];
?>
<!-- BLOG HEADER NAVBAR -->
<?php include 'includes/navbar.php'; ?>

<!-- BLOG CATEGORY NAV (PharmEasy-style) -->
<div class="container mt-5 mb-5">

  <?php if ($active_cat === 'Home'): ?>
    <!-- ===== FEATURED HERO POST ===== -->

    <!-- ===== TRENDING TOPICS ===== -->
    <div class="mb-5">
      <h3 class="section-title mb-1">Popular <span>Articals</span></h3>
      <p class="section-subtitle mb-4">Browse articles by health topic</p>
      <div class="row g-3">
        <?php
        $topCats = array_slice(array_filter($blog_categories, fn($c) => $c !== 'Home'), 0, 8);
        $catIcons = [
          'Chronic Ailments' => 'fa-heartbeat',
          'Home Remedies' => 'fa-leaf',
          'Lifestyle' => 'fa-coffee',
          'Wellness' => 'fa-spa',
          'Health Today' => 'fa-newspaper',
          'Conditions' => 'fa-stethoscope',
          'Founders Desk' => 'fa-user-tie',
          'Research & Insights' => 'fa-microscope',
          'Mental Wellness' => 'fa-brain',
          'Baby Care' => 'fa-baby',
          "Women's Health" => 'fa-venus',
        ];
        foreach ($topCats as $cat):
          $color = $cat_colors[$cat] ?? 'var(--primary)';
          $icon = $catIcons[$cat] ?? 'fa-bookmark';
          $count = count(array_filter($blogs, fn($b) => $b['category'] === $cat));
          ?>
          <div class="col-6 col-md-3">
            <a href="blog.php?cat=<?= urlencode($cat) ?>" class="text-decoration-none">
              <div class="blog-cat-card" style="--cat-color:<?= $color ?>;">
                <div class="blog-cat-icon"><i class="fas <?= $icon ?>"></i></div>
                <div class="fw-700 mt-2" style="font-size:.88rem;color:var(--text-primary);"><?= htmlspecialchars($cat) ?>
                </div>
                <div class="text-muted" style="font-size:.76rem;"><?= $count ?> article<?= $count != 1 ? 's' : '' ?></div>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>

  <!-- ===== BLOG GRID ===== -->
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div>
      <h3 class="section-title mb-0">
        <?= $active_cat === 'Home' ? 'Latest <span>Articles</span>' : htmlspecialchars($active_cat) ?>
      </h3>
      <p class="section-subtitle mt-1"><?= count($filtered) ?> articles</p>
    </div>
    <?php if ($active_cat !== 'Home'): ?>
      <a href="blog.php" class="view-all-link"><i class="fas fa-arrow-left me-1"></i> All Topics</a>
    <?php endif; ?>
  </div>

  <div class="row gy-4">
    <?php foreach ($filtered as $b):
      $color = $cat_colors[$b['category']] ?? 'var(--primary)';
      ?>
      <div class="col-lg-4 col-md-6 animate-fade-up">
        <a href="blog-detail.php?slug=<?= $b['slug'] ?>" class="text-decoration-none d-block h-100">
          <article class="blog-card blog-card-mint h-100">
            <div class="blog-card-img">
              <span class="click-me-hint">Click Me ✨</span>
              <img src="<?= $b['img'] ?>" alt="<?= htmlspecialchars($b['title']) ?>" loading="lazy">
              <span class="blog-cat-pill" style="background:<?= $color ?>;"><?= htmlspecialchars($b['category']) ?></span>
            </div>
            <div class="blog-card-body">
              <h4 class="blog-card-title"><?= htmlspecialchars($b['title']) ?></h4>
              <p class="blog-card-excerpt"><?= htmlspecialchars(substr($b['excerpt'], 0, 110)) ?>…</p>
              <div class="blog-card-meta">
                <div class="blog-avatar-sm"><?= strtoupper(substr($b['author'], 0, 2)) ?></div>
                <div class="flex-grow-1">
                  <span class="fw-700" style="font-size:.78rem;"><?= htmlspecialchars($b['author']) ?></span>
                  <span class="text-muted ms-2" style="font-size:.75rem;"><?= $b['date'] ?></span>
                </div>
                <span class="blog-read-badge"><i class="fas fa-clock me-1"></i><?= $b['read_time'] ?> min</span>
              </div>
            </div>
          </article>
        </a>
      </div>
    <?php endforeach; ?>
  </div>

</div>
<div class="blog-cat-nav sticky-top"
  style="top:0;z-index:1040;background:#fff;border-bottom:2px solid var(--gray-200);box-shadow:0 2px 8px rgba(0,0,0,.05);">
  <div class="container">
    <div class="d-flex align-items-center overflow-auto gap-0" style="scrollbar-width:none;">
      <?php foreach ($blog_categories as $cat):
        $isActive = ($cat === $active_cat);
        $color = $cat_colors[$cat] ?? 'var(--primary)';
        ?>
        <a href="blog.php?cat=<?= urlencode($cat) ?>"
          class="blog-cat-link flex-shrink-0 px-3 py-3 fw-600 text-nowrap text-decoration-none position-relative"
          style="font-size:.88rem;color:<?= $isActive ? $color : 'var(--text-secondary)' ?>;border-bottom:<?= $isActive ? "3px solid $color" : '3px solid transparent' ?>;transition:all .2s;<?= $cat === 'Home' ? 'margin-left:0;' : '' ?>">
          <?= htmlspecialchars($cat) ?>
          <?php if ($cat !== 'Home'): ?><i class="fas fa-chevron-down ms-1"
              style="font-size:.62rem;opacity:.6;"></i><?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>



<style>
  /* ===== BLOG PAGE STYLES ===== */
  .blog-cat-link:hover {
    color: var(--primary) !important;
  }

  .blog-cat-badge {
    display: inline-block;
    padding: .28rem .75rem;
    border-radius: 99px;
    font-size: .75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .6px;
    width: fit-content;
  }

  .blog-title-lg {
    font-size: 1.7rem;
    font-weight: 800;
    color: var(--text-primary);
    line-height: 1.25;
    font-family: 'Plus Jakarta Sans', sans-serif;
  }

  .blog-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: .75rem;
    font-weight: 700;
    flex-shrink: 0;
  }

  .blog-avatar-sm {
    width: 28px;
    height: 28px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: .62rem;
    font-weight: 700;
    flex-shrink: 0;
  }

  /* Category cards */
  .blog-cat-card {
    background: #fff;
    border: 1.5px solid var(--gray-200);
    border-radius: var(--radius-lg);
    padding: 1.3rem 1rem;
    text-align: center;
    transition: all var(--transition);
  }

  .blog-cat-card:hover {
    border-color: var(--cat-color);
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, .1);
  }

  .blog-cat-icon {
    width: 52px;
    height: 52px;
    border-radius: var(--radius-md);
    background: color-mix(in srgb, var(--cat-color) 15%, transparent);
    color: var(--cat-color);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    margin: 0 auto;
    transition: transform var(--transition);
  }

  .blog-cat-card:hover .blog-cat-icon {
    transform: scale(1.12) rotate(-6deg);
  }

  /* Blog cards */
  .blog-card {
    background: #fff;
    border-radius: var(--radius-lg);
    border: 1.5px solid var(--gray-200);
    overflow: hidden;
    transition: all var(--transition);
  }

  .blog-card:hover {
    border-color: var(--primary);
    transform: translateY(-6px);
    box-shadow: var(--shadow-md);
  }

  .blog-card-img {
    height: 200px;
    overflow: hidden;
    position: relative;
  }

  .blog-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .4s ease;
  }

  .blog-card:hover .blog-card-img img {
    transform: scale(1.06);
  }

  .blog-cat-pill {
    position: absolute;
    top: .8rem;
    left: .8rem;
    color: #fff;
    font-size: .68rem;
    font-weight: 700;
    padding: .2rem .6rem;
    border-radius: 99px;
    text-transform: uppercase;
    letter-spacing: .5px;
  }

  .blog-card-body {
    padding: 1.2rem;
  }

  .blog-card-title {
    font-size: 1rem;
    font-weight: 800;
    color: var(--text-primary);
    line-height: 1.35;
    margin-bottom: .6rem;
    font-family: 'Plus Jakarta Sans', sans-serif;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .blog-card-excerpt {
    font-size: .85rem;
    color: var(--text-muted);
    line-height: 1.6;
    margin-bottom: 1rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .blog-card-meta {
    display: flex;
    align-items: center;
    gap: .6rem;
    padding-top: .8rem;
    border-top: 1px solid var(--gray-100);
  }

  .blog-read-badge {
    background: var(--primary-light);
    color: var(--primary-dark);
    font-size: .72rem;
    font-weight: 700;
    padding: .2rem .55rem;
    border-radius: 99px;
    white-space: nowrap;
  }
</style>

<?php include 'includes/footer.php'; ?>
</body>

</html>