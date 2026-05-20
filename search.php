<?php
$page_title = 'Search Results';
require_once 'config/database.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$dest_results = [];
$hotel_results = [];
$attraction_results = [];

if ($query !== '') {
    $search = '%' . $query . '%';

    // Search destinations
    $stmt = $conn->prepare("SELECT d.*, c.name AS category_name FROM destinations d LEFT JOIN categories c ON d.category_id = c.id WHERE d.name LIKE :q OR d.description LIKE :q2 OR d.location LIKE :q3 OR d.district LIKE :q4 ORDER BY d.name");
    $stmt->execute([':q' => $search, ':q2' => $search, ':q3' => $search, ':q4' => $search]);
    $dest_results = $stmt->fetchAll();

    // Search hotels
    $stmt = $conn->prepare("SELECT h.*, d.name AS dest_name FROM hotels h LEFT JOIN destinations d ON h.destination_id = d.id WHERE h.name LIKE :q OR h.description LIKE :q2 OR h.address LIKE :q3 ORDER BY h.name");
    $stmt->execute([':q' => $search, ':q2' => $search, ':q3' => $search]);
    $hotel_results = $stmt->fetchAll();

    // Search attractions
    $stmt = $conn->prepare("SELECT a.*, d.name AS dest_name FROM attractions a LEFT JOIN destinations d ON a.destination_id = d.id WHERE a.name LIKE :q OR a.description LIKE :q2 ORDER BY a.name");
    $stmt->execute([':q' => $search, ':q2' => $search]);
    $attraction_results = $stmt->fetchAll();
}

$total = count($dest_results) + count($hotel_results) + count($attraction_results);

require_once 'includes/header.php';
?>

    <div class="page-header">
        <div class="container">
            <h1><i class="fas fa-search"></i> Search Results</h1>
            <?php if ($query): ?>
            <p>Showing <?php echo $total; ?> result<?php echo $total != 1 ? 's' : ''; ?> for "<strong><?php echo htmlspecialchars($query); ?></strong>"</p>
            <?php else: ?>
            <p>Enter a keyword to search destinations, hotels, and attractions</p>
            <?php endif; ?>
        </div>
    </div>

    <section class="section">
        <div class="container">

            <!-- Search Form -->
            <form action="search.php" method="GET" style="max-width: 600px; margin: 0 auto 40px;">
                <div class="hero-search" style="box-shadow: var(--shadow-md); border: 1px solid var(--border);">
                    <input type="text" name="q" id="searchInput" placeholder="Search destinations, hotels, attractions..." value="<?php echo htmlspecialchars($query); ?>">
                    <button type="submit"><i class="fas fa-search"></i> Search</button>
                </div>
            </form>

            <?php if ($query === ''): ?>
            <div class="empty-state">
                <i class="fas fa-search"></i>
                <h3>Start Searching</h3>
                <p>Type a keyword above to find destinations, hotels, and attractions across Nepal.</p>
            </div>

            <?php elseif ($total === 0): ?>
            <div class="empty-state">
                <i class="fas fa-search"></i>
                <h3>No results found</h3>
                <p>We couldn't find anything matching "<strong><?php echo htmlspecialchars($query); ?></strong>". Try different keywords.</p>
            </div>

            <?php else: ?>

                <!-- Destination Results -->
                <?php if (count($dest_results) > 0): ?>
                <div class="search-section">
                    <h2><i class="fas fa-map-marked-alt"></i> Destinations <span class="result-count"><?php echo count($dest_results); ?></span></h2>
                    <div class="card-grid">
                        <?php foreach ($dest_results as $dest): ?>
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
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Hotel Results -->
                <?php if (count($hotel_results) > 0): ?>
                <div class="search-section">
                    <h2><i class="fas fa-hotel"></i> Hotels <span class="result-count"><?php echo count($hotel_results); ?></span></h2>
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <?php foreach ($hotel_results as $hotel): ?>
                        <div class="hotel-card">
                            <div class="hotel-card-image">
                                <?php if ($hotel['image'] && file_exists($hotel['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($hotel['image']); ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>">
                                <?php else: ?>
                                    <div class="placeholder-icon"><i class="fas fa-hotel"></i></div>
                                <?php endif; ?>
                            </div>
                            <div class="hotel-card-body">
                                <h3><?php echo htmlspecialchars($hotel['name']); ?></h3>
                                <div class="hotel-location">
                                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($hotel['dest_name']); ?>
                                </div>
                                <p><?php echo htmlspecialchars($hotel['description']); ?></p>
                                <div class="hotel-card-footer">
                                    <span class="hotel-price"><?php echo htmlspecialchars($hotel['price_range']); ?></span>
                                    <span class="hotel-rating"><i class="fas fa-star"></i> <?php echo number_format($hotel['rating'], 1); ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Attraction Results -->
                <?php if (count($attraction_results) > 0): ?>
                <div class="search-section">
                    <h2><i class="fas fa-star"></i> Attractions <span class="result-count"><?php echo count($attraction_results); ?></span></h2>
                    <div class="card-grid">
                        <?php foreach ($attraction_results as $attr): ?>
                        <div class="card">
                            <div class="card-image" style="height: 160px;">
                                <?php if ($attr['image'] && file_exists($attr['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($attr['image']); ?>" alt="<?php echo htmlspecialchars($attr['name']); ?>">
                                <?php else: ?>
                                    <div class="placeholder-icon"><i class="fas fa-landmark"></i></div>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <h3><?php echo htmlspecialchars($attr['name']); ?></h3>
                                <p><?php echo htmlspecialchars(substr($attr['description'], 0, 120)); ?>...</p>
                                <div class="card-meta">
                                    <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($attr['dest_name']); ?></span>
                                    <span><i class="fas fa-ticket-alt"></i> <?php echo htmlspecialchars($attr['entry_fee']); ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

            <?php endif; ?>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
