<?php
$page_title = 'Browse All Categories — PharmaPlus';
include 'includes/head.php';
include 'includes/navbar.php';


require_once 'includes/config.php';

// Fetch categories and counts dynamically
$stmt = $pdo->query("
    SELECT c.name, COUNT(p.id) as product_count 
    FROM categories c 
    LEFT JOIN products p ON c.id = p.category_id 
    GROUP BY c.id
    ORDER BY c.name ASC
");
$dbCategories = $stmt->fetchAll();

// Style mapping (Icon and Color) based on category name
$styleMapping = [
  'Diabetes Care' => ['icon' => 'fa-heartbeat', 'color' => '#e74c3c'],
  'Skin Care' => ['icon' => 'fa-leaf', 'color' => '#27ae60'],
  'Baby Care' => ['icon' => 'fa-baby', 'color' => '#3498db'],
  'Fitness & Supplements' => ['icon' => 'fa-dumbbell', 'color' => '#e67e22'],
  'Mental Wellness' => ['icon' => 'fa-brain', 'color' => '#9b59b6'],
  'Eye Care' => ['icon' => 'fa-eye', 'color' => '#1abc9c'],
  'Dental Care' => ['icon' => 'fa-tooth', 'color' => '#2980b9'],
  'Women\'s Health' => ['icon' => 'fa-female', 'color' => '#e91e63'],
  'Men\'s Health' => ['icon' => 'fa-male', 'color' => '#34495e'],
  'Covid Essentials' => ['icon' => 'fa-viruses', 'color' => '#c0392b'],
  'Ayurvedic / Herbal' => ['icon' => 'fa-seedling', 'color' => '#2ecc71'],
  'Cold & Fever' => ['icon' => 'fa-thermometer-half', 'color' => '#16a085'],
];

$allCategories = [];
foreach ($dbCategories as $row) {
  $name = $row['name'];
  $style = $styleMapping[$name] ?? ['icon' => 'fa-file-prescription', 'color' => '#95a5a6']; // Default style
  $allCategories[] = [
    'name' => $name,
    'icon' => $style['icon'],
    'color' => $style['color'],
    'count' => $row['product_count'] . ' products'
  ];
}
?>

<!-- Title & Banner -->
<div class="bg-light py-4 border-bottom">
  <div class="container d-flex flex-column align-items-center justify-content-center text-center">
    <div
      style="width:60px;height:60px;background:var(--white);color:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;box-shadow:0 4px 15px rgba(0,0,0,0.05);margin-bottom:15px;">
      <i class="fas fa-th-large"></i>
    </div>
    <h3 class="fw-800 text-dark m-0">Browse Top Categories</h3>
    <p class="text-muted mt-2 mb-0" style="max-width:500px;">Explore our comprehensive range of high-quality medicines
      and healthcare products by category.</p>
  </div>
</div>

<div class="container my-5 pb-5">
  <div class="row g-4">
    <?php foreach ($allCategories as $cat): ?>
      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
        <a href="search.php?cat=<?= urlencode($cat['name']) ?>" class="category-grid-card">
          <div class="cat-icon-wrap" style="background: <?= $cat['color'] ?>15; color: <?= $cat['color'] ?>;">
            <i class="fas <?= $cat['icon'] ?>"></i>
          </div>
          <div class="cat-info">
            <h5 class="fw-700 m-0 text-dark">
              <?= htmlspecialchars($cat['name']) ?>
            </h5>
            <span class="text-muted fw-600" style="font-size:.8rem;">
              <?= $cat['count'] ?>
            </span>
          </div>
          <div class="cat-arrow">
            <i class="fas fa-chevron-right"></i>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<style>
  /* Clean PharmEasy Style Category Cards */
  .category-grid-card {
    display: flex;
    align-items: center;
    background: #fff;
    border: 1px solid var(--gray-200);
    border-radius: 12px;
    padding: 1.25rem;
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }

  .category-grid-card:hover {
    border-color: var(--primary);
    box-shadow: 0 10px 20px rgba(13, 155, 107, 0.08);
    transform: translateY(-3px);
  }

  .category-grid-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: var(--primary);
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .category-grid-card:hover::before {
    opacity: 1;
  }

  .cat-icon-wrap {
    width: 55px;
    height: 55px;
    min-width: 55px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    margin-right: 1.25rem;
    transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  }

  .category-grid-card:hover .cat-icon-wrap {
    transform: scale(1.1);
  }

  .cat-info h5 {
    font-size: 1.05rem;
    letter-spacing: -0.2px;
    transition: color 0.2s ease;
  }

  .category-grid-card:hover .cat-info h5 {
    color: var(--primary) !important;
  }

  .cat-arrow {
    margin-left: auto;
    color: var(--gray-400);
    font-size: 0.9rem;
    transform: translateX(-5px);
    opacity: 0;
    transition: all 0.3s ease;
  }

  .category-grid-card:hover .cat-arrow {
    transform: translateX(0);
    opacity: 1;
    color: var(--primary);
  }
</style>

<?php include 'includes/footer.php'; ?>
</body>

</html>