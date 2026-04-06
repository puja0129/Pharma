<?php
include 'includes/data.php';

// Get blog by slug
$slug = $_GET['slug'] ?? '';
$post = null;
foreach ($blogs as $b) {
  if ($b['slug'] === $slug) { $post = $b; break; }
}

if (!$post) {
  header('Location: blog.php'); exit;
}

// Related posts (same category, exclude current)
$related = array_filter($blogs, fn($b) => $b['category'] === $post['category'] && $b['id'] !== $post['id']);
$related = array_slice(array_values($related), 0, 3);

$page_title = $post['title'] . ' — PharmaPlus Blog';
$page_desc  = $post['excerpt'];

$cat_colors = [
  'Chronic Ailments' => '#e74c3c', 'Home Remedies' => '#27ae60',
  'Lifestyle' => '#e67e22', 'Wellness' => '#0d9b6b',
  'Health Today' => '#2980b9', 'Conditions' => '#8e44ad',
  'Founders Desk' => '#c0392b', 'Research & Insights' => '#16a085',
  'Mental Wellness' => '#9b59b6', 'Baby Care' => '#3498db',
  "Women's Health" => '#e91e63',
];
$color = $cat_colors[$post['category']] ?? 'var(--primary)';
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!-- BLOG CATEGORY NAV -->
<div class="blog-cat-nav" style="background:#fff;border-bottom:2px solid var(--gray-200);box-shadow:0 2px 8px rgba(0,0,0,.05);">
  <div class="container">
    <div class="d-flex align-items-center overflow-auto gap-0" style="scrollbar-width:none;">
      <?php foreach ($blog_categories as $cat): ?>
      <a href="blog.php?cat=<?= urlencode($cat) ?>"
         class="flex-shrink-0 px-3 py-3 fw-600 text-nowrap text-decoration-none"
         style="font-size:.88rem;color:var(--text-secondary);border-bottom:3px solid transparent;transition:color .2s;"
         onmouseover="this.style.color='<?= $cat_colors[$cat] ?? 'var(--primary)' ?>'"
         onmouseout="this.style.color='var(--text-secondary)'">
        <?= htmlspecialchars($cat) ?>
        <?php if ($cat !== 'Home'): ?><i class="fas fa-chevron-down ms-1" style="font-size:.62rem;opacity:.6;"></i><?php endif; ?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- BREADCRUMB -->
<div class="pharma-breadcrumb">
  <div class="container">
    <ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="index.php">Home</a></li>
      <li class="breadcrumb-item"><a href="blog.php">Blog</a></li>
      <li class="breadcrumb-item"><a href="blog.php?cat=<?= urlencode($post['category']) ?>"><?= htmlspecialchars($post['category']) ?></a></li>
      <li class="breadcrumb-item active"><?= htmlspecialchars(substr($post['title'],0,40)) ?>…</li>
    </ol>
  </div>
</div>

<div class="container mt-5 mb-5">
  <div class="blog-split-layout">
    
    <!-- LEFT: LARGE IMMERSIVE IMAGE -->
    <div class="blog-split-img">
      <img src="<?= $post['img'] ?>" alt="<?= htmlspecialchars($post['title']) ?>" class="w-100 h-100" style="object-fit:cover;">
    </div>

    <!-- RIGHT: CONTENT -->
    <div class="blog-split-content">
      <article class="blog-article animate-fade-up">
        <div class="mb-3">
          <span class="blog-cat-badge" style="background:<?= $color ?>20;color:<?= $color ?>;border:1px solid <?= $color ?>30;">
            <?= htmlspecialchars($post['category']) ?>
          </span>
        </div>
        <h1 class="blog-article-title mb-4"><?= htmlspecialchars($post['title']) ?></h1>
        
        <div class="blog-article-meta mb-5">
          <div class="blog-avatar"><?= strtoupper(substr($post['author'],0,2)) ?></div>
          <div>
            <div class="fw-700" style="font-size:.92rem;"><?= htmlspecialchars($post['author']) ?></div>
            <div class="text-muted" style="font-size:.8rem;"><?= htmlspecialchars($post['author_role']) ?></div>
          </div>
          <div class="ms-auto text-end">
            <div class="text-muted" style="font-size:.8rem;"><i class="fas fa-calendar-alt me-1"></i><?= $post['date'] ?></div>
          </div>
        </div>

        <div class="blog-content">
          <p class="lead fw-600 mb-4" style="font-size:1.15rem; color:var(--primary-dark);"><?= htmlspecialchars($post['excerpt']) ?></p>
          <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
          
          <h2 class="mt-5">Expert Medical Insights</h2>
          <p>Our healthcare professionals at PharmaPlus emphasize that consistent monitoring and evidence-based treatments are the cornerstone of modern wellness. This article aims to provide you with the latest clinical perspectives translated into actionable daily habits.</p>

          <div class="blog-highlight-box pulse-emerald-lite">
            <i class="fas fa-certificate text-primary me-2"></i>
            <strong>Verified Information:</strong> Every piece of content is reviewed against the latest pharmaceutical guidelines.
          </div>

          <p>Maintaining a healthy lifestyle isn't just about medications; it's about the synergy between nutrition, mental health, and physical activity. We recommend consulting with our in-house pharmacists for personalized guidance on your health journey.</p>
        </div>

        <!-- Tags & Share -->
        <div class="mt-5 pt-4 border-top d-flex flex-wrap align-items-center justify-content-between gap-3">
           <div class="tags">
             <?php foreach ($post['tags'] as $tag): ?>
             <a href="blog.php?cat=<?= urlencode($tag) ?>" class="blog-tag"><?= htmlspecialchars($tag) ?></a>
             <?php endforeach; ?>
           </div>
           <div class="blog-share">
              <a href="#" class="share-btn" style="background:#1877f2;"><i class="fab fa-facebook-f"></i></a>
              <a href="#" class="share-btn" style="background:#25d366;"><i class="fab fa-whatsapp"></i></a>
              <a href="#" class="share-btn" style="background:#0077b5;"><i class="fab fa-linkedin-in"></i></a>
           </div>
        </div>
      </article>

      <!-- RELATED ARTICLES SECTION BELOW CONTENT -->
      <?php if (!empty($related)): ?>
      <div class="mt-5 pt-5 border-top">
        <h5 class="fw-800 mb-4">You Might Also Like</h5>
        <div class="row g-3">
          <?php foreach ($related as $r): ?>
          <div class="col-md-4">
            <a href="blog-detail.php?slug=<?= $r['slug'] ?>" class="text-decoration-none d-block">
              <div class="card border-0 shadow-sm rounded-custom overflow-hidden h-100">
                <img src="<?= $r['img'] ?>" class="card-img-top" style="height:120px;object-fit:cover;">
                <div class="card-body p-3">
                  <div class="fw-700" style="font-size:.85rem;line-height:1.3;"><?= htmlspecialchars($r['title']) ?></div>
                </div>
              </div>
            </a>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<style>
.blog-cat-badge {
  display: inline-block;
  padding: .28rem .75rem;
  border-radius: 99px;
  font-size: .75rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .6px;
}
.blog-article-title {
  font-size: 2rem;
  font-weight: 800;
  color: var(--text-primary);
  line-height: 1.22;
  font-family: 'Plus Jakarta Sans', sans-serif;
}
.blog-article-meta {
  display: flex;
  align-items: center;
  gap: .8rem;
  padding: 1rem 1.2rem;
  background: var(--gray-50);
  border-radius: var(--radius-md);
  border: 1px solid var(--gray-200);
}
.blog-avatar {
  width: 40px; height: 40px;
  background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  color: #fff; font-size: .75rem; font-weight: 700; flex-shrink: 0;
}
.blog-hero-img { border-radius: var(--radius-xl); overflow: hidden; }
.blog-hero-img img { height: 400px; object-fit: cover; }
.blog-content h2 {
  font-size: 1.35rem;
  font-weight: 800;
  color: var(--text-primary);
  margin: 2rem 0 1rem;
  font-family: 'Plus Jakarta Sans', sans-serif;
}
.blog-content p { color: var(--text-secondary); line-height: 1.8; margin-bottom: 1.1rem; }
.blog-highlight-box {
  background: var(--primary-light);
  border-left: 4px solid var(--primary);
  border-radius: 0 var(--radius-md) var(--radius-md) 0;
  padding: 1rem 1.2rem;
  margin: 1.5rem 0;
  font-size: .9rem;
  color: var(--primary-dark);
}
.blog-warning-box {
  background: var(--accent-light);
  border-left: 4px solid var(--accent);
  border-radius: 0 var(--radius-md) var(--radius-md) 0;
  padding: 1rem 1.2rem;
  margin: 1.5rem 0;
  font-size: .9rem;
  color: var(--accent);
}
.blog-list { list-style: none; padding: 0; margin: .5rem 0 1.5rem; }
.blog-list li {
  display: flex; align-items: flex-start; gap: .7rem;
  padding: .55rem 0;
  color: var(--text-secondary);
  font-size: .93rem;
  border-bottom: 1px solid var(--gray-100);
}
.blog-list li:last-child { border-bottom: none; }
.blog-list li i { color: var(--primary); margin-top: .1rem; flex-shrink: 0; }
.blog-tag {
  display: inline-block;
  background: var(--gray-100);
  color: var(--text-secondary);
  font-size: .78rem;
  font-weight: 600;
  padding: .25rem .65rem;
  border-radius: 99px;
  margin-right: .4rem;
  margin-bottom: .4rem;
  transition: all var(--transition);
  text-decoration: none;
  border: 1px solid var(--gray-200);
}
.blog-tag:hover { background: var(--primary-light); color: var(--primary-dark); border-color: var(--primary-mid); }
.blog-share { display: flex; align-items: center; }
.share-btn {
  width: 34px; height: 34px;
  border-radius: 50%;
  color: #fff;
  display: inline-flex; align-items: center; justify-content: center;
  font-size: .82rem;
  margin-right: .4rem;
  transition: transform var(--transition), opacity var(--transition);
  text-decoration: none;
}
.share-btn:hover { transform: translateY(-2px); opacity: .9; color: #fff; }
/* Sidebar */
.blog-sidebar-card {
  background: #fff;
  border: 1.5px solid var(--gray-200);
  border-radius: var(--radius-lg);
  padding: 1.3rem;
}
.sidebar-heading {
  font-size: .8rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .8px;
  color: var(--text-muted);
  margin-bottom: 1rem;
  padding-bottom: .6rem;
  border-bottom: 1px solid var(--gray-200);
}
.blog-newsletter-card {
  background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary-mid) 100%);
  border-radius: var(--radius-lg);
  padding: 1.5rem;
  border: 1.5px solid var(--primary-mid);
}
.related-item {
  display: flex; align-items: flex-start; gap: .8rem;
  padding: .7rem 0;
  border-bottom: 1px solid var(--gray-100);
  transition: opacity var(--transition);
}
.related-item:hover { opacity: .8; }
.related-img {
  width: 60px; height: 55px;
  border-radius: var(--radius-sm);
  overflow: hidden;
  flex-shrink: 0;
}
.related-img img { width: 100%; height: 100%; object-fit: cover; }
.popular-num {
  width: 26px; height: 26px;
  background: var(--primary-light);
  color: var(--primary-dark);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: .75rem;
  font-weight: 800;
  flex-shrink: 0;
}
</style>

<?php include 'includes/footer.php'; ?>
</body>
</html>
