<?php
// includes/data.php — Central Data Fetcher (MySQL connected)

require_once __DIR__ . '/config.php';

// 1. Fetch Products
$stmt = $pdo->query("
    SELECT p.*, 
           c.name as category_name, 
           b.name as brand_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN brands b ON p.brand_id = b.id
    WHERE p.status = 'Active'
");
$db_products = $stmt->fetchAll();

$products = [];
foreach($db_products as $row) {
    // Generate some mock extra metrics that PharmEasy uses (reviews, rating)
    $products[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'brand' => $row['brand_name'] ?? 'Generic',
        'category' => $row['category_name'] ?? 'Other',
        'price' => (float)$row['price'],
        'mrp' => (float)$row['price'] + ((float)$row['price'] * 0.2), // Mock 20% higher MRP
        'discount' => 20,
        'rx' => (bool)$row['prescription_required'],
        'rating' => 4.5,
        'reviews' => 342,
        'img' => $row['image'] ?: 'https://via.placeholder.com/150',
        'desc' => $row['description']
    ];
}

// 2. Fetch Brands
$brandStmt = $pdo->query("SELECT * FROM brands");
$brands = array_column($brandStmt->fetchAll(), 'name');

// 3. Blog Categories
$blog_categories = [
  'Home', 'Chronic Ailments', 'Home Remedies', 'Lifestyle',
  'Wellness', 'Health Today', 'Conditions', 'Founders Desk', 'Research & Insights',
  'Mental Wellness', 'Baby Care', "Women's Health"
];

// 4. Fetch Blogs
$blogStmt = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC");
$db_blogs = $blogStmt->fetchAll();
$blogs = [];
foreach($db_blogs as $row) {
    $blogs[] = [
        'id' => $row['id'],
        'slug' => $row['slug'],
        'category' => $row['category'],
        'title' => $row['title'],
        'excerpt' => $row['excerpt'],
        'content' => $row['content'] ?? $row['excerpt'],
        'author' => $row['author'],
        'author_role' => 'Contributor',
        'read_time' => $row['read_time'],
        'views' => $row['views'],
        'date' => date('d M Y', strtotime($row['created_at'])),
        'img' => $row['image'] ?: 'https://via.placeholder.com/600',
        'tags' => ['Health', 'Wellness'],
        'status' => $row['status']
    ];
}

// 5. Fetch Orders (Filter by user if not admin in dashboard)
$ordersQuery = "SELECT o.*, u.name as user_name FROM orders o LEFT JOIN users u ON o.user_id = u.id";
$orderParams = [];

// If we're on the user side (not admin directory), only show current user's orders
$is_admin_path = strpos($_SERVER['REQUEST_URI'], '/admin/') !== false;
if (isLoggedIn() && !$is_admin_path) {
    $ordersQuery .= " WHERE o.user_id = ?";
    $orderParams[] = getUser()['id'];
}
$ordersQuery .= " ORDER BY o.created_at DESC";

$orderStmt = $pdo->prepare($ordersQuery);
$orderStmt->execute($orderParams);
$db_orders = $orderStmt->fetchAll();
$orders = [];
foreach($db_orders as $o) {
   $itemCountStmt = $pdo->prepare("SELECT SUM(quantity) as items FROM order_items WHERE order_id = ?");
   $itemCountStmt->execute([$o['id']]);
   $itemCount = $itemCountStmt->fetchColumn() ?: 1;

   $orders[] = [
      'id' => 'ORD-' . str_pad($o['id'], 6, '0', STR_PAD_LEFT),
      'raw_id' => $o['id'],
      'date' => date('d M Y', strtotime($o['created_at'])),
      'items' => $itemCount,
      'amount' => $o['total_amount'],
      'status' => $o['status'],
      'rx' => false,
      'customer' => $o['user_name'] ?? 'Guest'
   ];
}

// Fallback dummy orders if database is fresh/empty
if (empty($orders)) {
    $orders = [
      ['id'=>'ORD-001234','raw_id'=>1,'date'=>'28 Mar 2026','items'=>3,'amount'=>512,'status'=>'Pending','rx'=>false,'customer'=>'Rahul Sharma'],
      ['id'=>'ORD-001198','raw_id'=>2,'date'=>'20 Mar 2026','items'=>1,'amount'=>199,'status'=>'Pending','rx'=>false,'customer'=>'Pooja Patel'],
      ['id'=>'ORD-001145','raw_id'=>3,'date'=>'12 Mar 2026','items'=>2,'amount'=>150,'status'=>'Approved','rx'=>true,'customer'=>'Rahul Sharma'],
      ['id'=>'ORD-001099','raw_id'=>4,'date'=>'05 Mar 2026','items'=>4,'amount'=>823,'status'=>'Pending','rx'=>true,'customer'=>'Amit Kumar'],
    ];
}
