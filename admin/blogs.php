<?php
require_once '../includes/config.php';
requireAdmin();

$page_title = 'Blog Management';
$blogs = $pdo->query("SELECT * FROM blogs ORDER BY id DESC")->fetchAll();

$msg = $_GET['msg'] ?? '';
$alert = '';
if($msg == 'added') $alert = ['type' => 'success', 'text' => 'Article published successfully!'];
if($msg == 'updated') $alert = ['type' => 'success', 'text' => 'Article updated!'];
if($msg == 'deleted') $alert = ['type' => 'danger', 'text' => 'Article deleted.'];

$cat_colors = [
  'Chronic Ailments'=>'#e74c3c','Home Remedies'=>'#27ae60','Lifestyle'=>'#e67e22',
  'Wellness'=>'#0d9b6b','Health Today'=>'#2980b9','Conditions'=>'#8e44ad',
  'Founders Desk'=>'#c0392b','Research & Insights'=>'#16a085','Mental Wellness'=>'#9b59b6',
  'Baby Care'=>'#3498db',"Women's Health"=>'#e91e63',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'includes/head.php'; ?>
</head>
<body style="background:var(--gray-50);">

<div class="admin-layout">
  <?php include 'includes/sidebar.php'; ?>

  <div class="flex-grow-1" style="overflow-x:hidden;">
    <?php include 'includes/topbar.php'; ?>

    <div class="p-4 p-md-5">

      <?php if($alert): ?>
        <div class="alert alert-<?= $alert['type'] ?> alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
          <i class="fas fa-check-circle me-2"></i> <?= $alert['text'] ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <!-- Page Header -->
      <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
          <h4 class="fw-800 mb-1" style="font-family:'Plus Jakarta Sans',sans-serif;">Blog Management</h4>
          <p class="text-muted mb-0 fw-600" style="font-size:.88rem;">Create, edit and publish health blog articles</p>
        </div>
        <a href="add_blog.php" class="btn btn-primary-custom px-4 py-2 fw-700 shadow-sm">
          <i class="fas fa-plus me-2"></i>Write New Article
        </a>
      </div>

      <div class="admin-table-wrap shadow-sm animate-fade-up">
        <div class="admin-table-header">
          <div class="d-flex align-items-center justify-content-between w-100 flex-wrap gap-3">
            <h5 class="mb-0">All Articles</h5>
        <div class="input-group input-group-sm" style="width:180px;">
          <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-filter"></i></span>
          <select id="blogFilter" class="form-select border-start-0 ps-0 shadow-none bg-light pt-0 pb-0" style="font-size: .8rem;">
            <option value="">All Categories</option>
            <?php foreach($blog_categories as $cat): ?>
              <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="input-group input-group-sm" style="width:220px;">
          <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-search"></i></span>
          <input type="text" id="blogSearch" class="form-control border-start-0 ps-0 shadow-none bg-light" placeholder="Search articles...">
        </div>
      </div>
    </div>

        <div class="table-responsive">
          <table class="admin-table" id="blogTable">
            <thead>
              <tr>
                <th width="60">Image</th>
                <th>Article</th>
                <th>Category</th>
                <th>Author</th>
                <th>Stats</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($blogs as $b):
                $c = $cat_colors[$b['category']] ?? 'var(--primary)';
                $status = $b['status'] ?? 'Published';
              ?>
              <tr>
                <td>
                  <div style="width:50px;height:50px;border-radius:8px;overflow:hidden;flex-shrink:0;">
                    <img src="../<?= htmlspecialchars($b['image'] ?? 'assets/img/blog-default.jpg') ?>" alt="" class="w-100 h-100" style="object-fit:cover;">
                  </div>
                </td>
                <td>
                  <strong class="text-dark d-block mb-1" style="font-size:.9rem;line-height:1.3;max-width:300px;"><?= htmlspecialchars($b['title'] ?? '') ?></strong>
                  <span class="text-muted" style="font-size:.75rem;"><i class="fas fa-calendar me-1"></i><?= date('d M Y', strtotime($b['created_at'] ?? 'now')) ?></span>
                </td>
                <td>
                  <span class="badge rounded-pill" style="background:<?= $c ?>20;color:<?= $c ?>;border:1px solid <?= $c ?>30;font-size:.72rem;font-weight:700;padding:.25rem .65rem;">
                    <?= htmlspecialchars($b['category'] ?? 'General') ?>
                  </span>
                </td>
                <td>
                  <span style="font-size:.82rem;font-weight:600;color:var(--text-secondary);"><?= htmlspecialchars($b['author'] ?? 'Team') ?></span>
                </td>
                <td>
                  <div style="font-size:.78rem;color:var(--text-muted);">
                    <div><i class="fas fa-eye me-1"></i><?= number_format($b['views']) ?> views</div>
                    <div><i class="fas fa-clock me-1"></i><?= $b['read_time'] ?> min read</div>
                  </div>
                </td>
                <td>
                  <span class="status-badge <?= $status === 'Published' ? 'status-delivered' : 'status-pending' ?>">
                    <?= $status ?>
                  </span>
                </td>
                <td class="text-end">
                  <a href="../blog-detail.php?slug=<?= $b['slug'] ?>" target="_blank" class="action-btn action-view shadow-sm" title="View"><i class="fas fa-eye"></i></a>
                  <a href="edit_blog.php?id=<?= $b['id'] ?>" class="action-btn action-edit shadow-sm ms-1" title="Edit"><i class="fas fa-pen"></i></a>
                  <button class="action-btn action-delete shadow-sm ms-1" onclick="confirmDelete(<?= $b['id'] ?>, '<?= htmlspecialchars(addslashes($b['title'])) ?>')" title="Delete"><i class="fas fa-trash-alt"></i></button>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('blogFilter').addEventListener('change', filterResults);
document.getElementById('blogSearch').addEventListener('keyup', filterResults);

function filterResults() {
  const q = document.getElementById('blogSearch').value.toLowerCase();
  const c = document.getElementById('blogFilter').value.toLowerCase();
  const rows = document.querySelectorAll('#blogTable tbody tr');
  
  rows.forEach(row => {
    const text = row.innerText.toLowerCase();
    const category = row.querySelector('.badge').innerText.toLowerCase();
    const matchesQuery = text.includes(q);
    const matchesCategory = c === '' || category === c;
    row.style.display = (matchesQuery && matchesCategory) ? '' : 'none';
  });
}

function confirmDelete(id, title) {
    Swal.fire({
        title: 'Delete Article?',
        html: `Are you sure you want to delete:<br><strong>"${title}"</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Yes, Delete'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `delete_blog.php?id=${id}`;
        }
    });
}
</script>
    </div>
  </div>
</div>
</body>
</html>
