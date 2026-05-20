<?php
$page_title = 'Home';
require_once 'config/database.php';

// Fetch featured destinations
$stmt = $conn->query("SELECT d.*, c.name AS category_name FROM destinations d LEFT JOIN categories c ON d.category_id = c.id WHERE d.featured = 1 ORDER BY d.name LIMIT 6");
$featured = $stmt->fetchAll();

// Fetch categories
$stmt = $conn->query("SELECT c.*, COUNT(d.id) AS dest_count FROM categories c LEFT JOIN destinations d ON c.id = d.category_id GROUP BY c.id ORDER BY c.name");
$categories = $stmt->fetchAll();

// Stats
$dest_count = $conn->query("SELECT COUNT(*) FROM destinations")->fetchColumn();
$hotel_count = $conn->query("SELECT COUNT(*) FROM hotels")->fetchColumn();
$attraction_count = $conn->query("SELECT COUNT(*) FROM attractions")->fetchColumn();
$category_count = $conn->query("SELECT COUNT(*) FROM categories")->fetchColumn();

require_once 'includes/header.php';
?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Discover the Beauty of <span>Nepal</span></h1>
            <p>Your comprehensive guide to exploring breathtaking destinations, finding the best hotels, and planning unforgettable journeys across the Himalayas.</p>
            <form action="search.php" method="GET" class="hero-search">
                <input type="text" name="q" placeholder="Search destinations, hotels, attractions..." id="heroSearch">
                <button type="submit"><i class="fas fa-search"></i> Search</button>
            </form>
        </div>
    </section>

    <!-- Featured Destinations -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>Featured Destinations</h2>
                <p>Explore the most popular and breathtaking places Nepal has to offer</p>
                <div class="accent-line"></div>
            </div>
            <div class="card-grid">
                <?php foreach ($featured as $dest): ?>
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
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div style="text-align: center; margin-top: 32px;">
                <a href="destinations.php" class="btn btn-primary"><i class="fas fa-compass"></i> View All Destinations</a>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="section" style="background: var(--bg);">
        <div class="container">
            <div class="section-header">
                <h2>Explore by Category</h2>
                <p>Find destinations based on your travel interests</p>
                <div class="accent-line"></div>
            </div>
            <div class="category-grid">
                <?php foreach ($categories as $cat): ?>
                <a href="destinations.php?category=<?php echo $cat['id']; ?>" class="category-card">
                    <i class="fas <?php echo htmlspecialchars($cat['icon']); ?>"></i>
                    <h3><?php echo htmlspecialchars($cat['name']); ?></h3>
                    <p><?php echo $cat['dest_count']; ?> destination<?php echo $cat['dest_count'] != 1 ? 's' : ''; ?></p>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <h3><?php echo $dest_count; ?></h3>
                    <p>Destinations</p>
                </div>
                <div class="stat-item">
                    <h3><?php echo $hotel_count; ?></h3>
                    <p>Hotels</p>
                </div>
                <div class="stat-item">
                    <h3><?php echo $attraction_count; ?></h3>
                    <p>Attractions</p>
                </div>
                <div class="stat-item">
                    <h3><?php echo $category_count; ?></h3>
                    <p>Categories</p>
                </div>
            </div>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
