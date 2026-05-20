<?php
$page_title = 'Destinations';
require_once 'config/database.php';

// Filters
$category_filter = isset($_GET['category']) ? intval($_GET['category']) : 0;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$per_page = 9;
$offset = ($page - 1) * $per_page;

// Build query
$where = '';
$params = [];
if ($category_filter > 0) {
    $where = ' WHERE d.category_id = :cat';
    $params[':cat'] = $category_filter;
}

// Count total
$count_sql = "SELECT COUNT(*) FROM destinations d" . $where;
$count_stmt = $conn->prepare($count_sql);
$count_stmt->execute($params);
$total = $count_stmt->fetchColumn();
$total_pages = ceil($total / $per_page);

// Fetch destinations
$sql = "SELECT d.*, c.name AS category_name FROM destinations d LEFT JOIN categories c ON d.category_id = c.id" . $where . " ORDER BY d.name LIMIT :limit OFFSET :offset";
$stmt = $conn->prepare($sql);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val, PDO::PARAM_INT);
}
$stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$destinations = $stmt->fetchAll();

// Fetch categories for filter
$cat_stmt = $conn->query("SELECT * FROM categories ORDER BY name");
$categories = $cat_stmt->fetchAll();

require_once 'includes/header.php';
?>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1><i class="fas fa-map-marked-alt"></i> Destinations</h1>
            <p>Explore all the beautiful places Nepal has to offer</p>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <!-- Filter Bar -->
            <div class="filter-bar">
                <label for="categoryFilter"><i class="fas fa-filter"></i> Filter by Category:</label>
                <form method="GET" action="destinations.php" style="display: flex; gap: 8px; align-items: center;">
                    <select name="category" id="categoryFilter" onchange="this.form.submit()">
                        <option value="0">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $category_filter == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </form>
                <span style="color: var(--text-light); font-size: 0.85rem;"><?php echo $total; ?> destination<?php echo $total != 1 ? 's' : ''; ?> found</span>
            </div>

            <?php if (count($destinations) > 0): ?>
            <div class="card-grid">
                <?php foreach ($destinations as $dest): ?>
                <div class="card">
                    <div class="card-image">
                        <?php if ($dest['image'] && file_exists($dest['image'])): ?>
                            <img src="<?php echo htmlspecialchars($dest['image']); ?>" alt="<?php echo htmlspecialchars($dest['name']); ?>">
                        <?php else: ?>
                            <div class="placeholder-icon"><i class="fas fa-mountain"></i></div>
                        <?php endif; ?>
                        <span class="card-badge"><?php echo htmlspecialchars($dest['category_name'] ?? 'Destination'); ?></span>
                    </div>
                    <div class="card-body">
                        <h3><a href="destination.php?id=<?php echo $dest['id']; ?>"><?php echo htmlspecialchars($dest['name']); ?></a></h3>
                        <p><?php echo htmlspecialchars(substr($dest['description'], 0, 150)); ?>...</p>
                        <div class="card-meta">
                            <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($dest['location']); ?></span>
                            <span><i class="fas fa-mountain"></i> <?php echo htmlspecialchars($dest['altitude']); ?></span>
                            <span><i class="fas fa-ticket-alt"></i> <?php echo htmlspecialchars($dest['entry_fee']); ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="?category=<?php echo $category_filter; ?>&page=<?php echo $page - 1; ?>"><i class="fas fa-chevron-left"></i></a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if ($i == $page): ?>
                        <span class="active"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="?category=<?php echo $category_filter; ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if ($page < $total_pages): ?>
                    <a href="?category=<?php echo $category_filter; ?>&page=<?php echo $page + 1; ?>"><i class="fas fa-chevron-right"></i></a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-map-marked-alt"></i>
                <h3>No destinations found</h3>
                <p>Try changing your filter or check back later.</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
