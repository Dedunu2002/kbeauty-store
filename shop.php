<?php
$pageTitle = 'Shop Korean Fashion';
require_once __DIR__ . '/config/db.php';

$db = getDB();

// Build query
$where = ['1=1'];
$params = [];

// Category filter
$catSlug = $_GET['cat'] ?? '';
if ($catSlug) {
    $stmt = $db->prepare("SELECT id FROM categories WHERE slug = ?");
    $stmt->execute([$catSlug]);
    $catRow = $stmt->fetch();
    if ($catRow) {
        $where[] = 'p.category_id = ?';
        $params[] = $catRow['id'];
    }
}

// Special filters
$filter = $_GET['filter'] ?? '';
if ($filter === 'new') { $where[] = 'p.is_new = 1'; }
if ($filter === 'featured') { $where[] = 'p.is_featured = 1'; }
if ($filter === 'sale') { $where[] = 'p.sale_price IS NOT NULL AND p.sale_price < p.price'; }

// Search
$search = trim($_GET['q'] ?? '');
if ($search) {
    $where[] = '(p.name LIKE ? OR p.description LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Price range
if (!empty($_GET['min_price'])) { $where[] = 'p.price >= ?'; $params[] = (float)$_GET['min_price']; }
if (!empty($_GET['max_price'])) { $where[] = 'p.price <= ?'; $params[] = (float)$_GET['max_price']; }

// Sort
$sort = $_GET['sort'] ?? 'newest';
$orderBy = match($sort) {
    'price_low' => 'COALESCE(p.sale_price, p.price) ASC',
    'price_high' => 'COALESCE(p.sale_price, p.price) DESC',
    'popular' => 'p.review_count DESC',
    'rating' => 'p.rating DESC',
    default => 'p.created_at DESC'
};

// Pagination
$perPage = 12;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

$whereStr = implode(' AND ', $where);

// Count
$countStmt = $db->prepare("SELECT COUNT(*) FROM products p WHERE $whereStr");
$countStmt->execute($params);
$totalProducts = $countStmt->fetchColumn();
$totalPages = ceil($totalProducts / $perPage);

// Products
$stmt = $db->prepare("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE $whereStr ORDER BY $orderBy LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$products = $stmt->fetchAll();

// Categories for sidebar
$stmt = $db->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY c.name");
$categories = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container">
    <!-- Breadcrumb -->
    <nav class="breadcrumb">
        <a href="<?= SITE_URL ?>/index.php">Home</a>
        <span class="sep">›</span>
        <span class="current">Shop<?= $search ? ' — "' . clean($search) . '"' : '' ?></span>
    </nav>

    <div class="shop-layout">
        <!-- ============================================
             🌸 SIDEBAR
             ============================================ -->
        <aside class="shop-sidebar" id="shopSidebar">
            <h3 style="font-family:var(--font-display); font-size:18px; margin-bottom:24px; color:var(--dark);">Filter ✨</h3>

            <!-- Categories -->
            <div class="filter-group">
                <div class="filter-title">Categories</div>
                <?php foreach ($categories as $cat): ?>
                <a href="<?= SITE_URL ?>/shop.php?cat=<?= clean($cat['slug']) ?>"
                   class="filter-option" style="<?= $catSlug === $cat['slug'] ? 'color:var(--pink-deep); font-weight:600;' : '' ?>">
                    <span><?= clean($cat['name']) ?></span>
                    <span style="margin-left:auto; font-size:12px; color:var(--text-light);">(<?= $cat['product_count'] ?>)</span>
                </a>
                <?php endforeach; ?>
            </div>

            <hr style="border: none; border-top: 1px solid var(--border); margin: 0 0 24px;">

            <!-- Price Range -->
            <div class="filter-group">
                <div class="filter-title">Price Range</div>
                <form method="GET" action="<?= SITE_URL ?>/shop.php">
                    <?php if ($catSlug): ?><input type="hidden" name="cat" value="<?= clean($catSlug) ?>"><?php endif; ?>
                    <div class="price-range-wrap">
                        <div class="price-range">
                            <input type="number" name="min_price" class="price-input" placeholder="Min" value="<?= clean($_GET['min_price'] ?? '') ?>">
                            <span style="color:var(--text-light);">—</span>
                            <input type="number" name="max_price" class="price-input" placeholder="Max" value="<?= clean($_GET['max_price'] ?? '') ?>">
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm" style="width:100%; justify-content:center;">Apply</button>
                    </div>
                </form>
            </div>

            <hr style="border: none; border-top: 1px solid var(--border); margin: 0 0 24px;">

            <!-- Quick Filters -->
            <div class="filter-group">
                <div class="filter-title">Quick Filters</div>
                <a href="<?= SITE_URL ?>/shop.php?filter=new" class="filter-option">
                    <span>✨ New Arrivals</span>
                </a>
                <a href="<?= SITE_URL ?>/shop.php?filter=featured" class="filter-option">
                    <span>⭐ Best Sellers</span>
                </a>
                <a href="<?= SITE_URL ?>/shop.php?filter=sale" class="filter-option">
                    <span>🏷️ On Sale</span>
                </a>
            </div>
        </aside>

        <!-- ============================================
             🌸 PRODUCTS MAIN
             ============================================ -->
        <main>
            <!-- Toolbar -->
            <div class="shop-toolbar">
                <div class="shop-result-count">
                    <?php if ($search): ?>
                    Showing results for "<strong><?= clean($search) ?></strong>" —
                    <?php endif; ?>
                    <strong><?= $totalProducts ?></strong> products found
                </div>
                <div class="shop-sort">
                    <div class="view-toggle">
                        <button class="view-btn active" data-view="grid" title="Grid View"><i class="fas fa-th"></i></button>
                        <button class="view-btn" data-view="list" title="List View"><i class="fas fa-list"></i></button>
                    </div>
                    <form method="GET" id="sortForm">
                        <?php if ($catSlug): ?><input type="hidden" name="cat" value="<?= clean($catSlug) ?>"><?php endif; ?>
                        <?php if ($filter): ?><input type="hidden" name="filter" value="<?= clean($filter) ?>"><?php endif; ?>
                        <?php if ($search): ?><input type="hidden" name="q" value="<?= clean($search) ?>"><?php endif; ?>
                        <select name="sort" class="sort-select" onchange="this.form.submit()">
                            <option value="newest" <?= $sort=='newest'?'selected':'' ?>>Newest First</option>
                            <option value="popular" <?= $sort=='popular'?'selected':'' ?>>Most Popular</option>
                            <option value="rating" <?= $sort=='rating'?'selected':'' ?>>Top Rated</option>
                            <option value="price_low" <?= $sort=='price_low'?'selected':'' ?>>Price: Low to High</option>
                            <option value="price_high" <?= $sort=='price_high'?'selected':'' ?>>Price: High to Low</option>
                        </select>
                    </form>
                </div>
            </div>

            <!-- Products Grid -->
            <?php if (!empty($products)): ?>
            <div class="products-grid" id="productsGrid">
                <?php foreach ($products as $product): ?>
                <?php include __DIR__ . '/includes/product-card.php'; ?>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>" class="page-btn">
                    <i class="fas fa-chevron-left"></i>
                </a>
                <?php endif; ?>

                <?php for ($p = max(1, $page - 2); $p <= min($totalPages, $page + 2); $p++): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>"
                   class="page-btn <?= $p == $page ? 'active' : '' ?>">
                    <?= $p ?>
                </a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>" class="page-btn">
                    <i class="fas fa-chevron-right"></i>
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php else: ?>
            <div class="empty-state">
                <span class="empty-icon">🔍</span>
                <h3 class="empty-title">No styles found</h3>
                <p class="empty-desc">Try adjusting your filters or search for something else 🌸</p>
                <a href="<?= SITE_URL ?>/shop.php" class="btn btn-primary">Browse All Styles</a>
            </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<!-- Quick View Modal -->
<div class="modal-overlay" id="quickViewModal">
    <div class="modal">
        <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
        <div id="quickViewBody"></div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
