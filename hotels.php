<?php
$page_title = 'Hotels';
require_once 'config/database.php';

// Filter by destination
$dest_filter = isset($_GET['destination']) ? intval($_GET['destination']) : 0;

$where = '';
$params = [];
if ($dest_filter > 0) {
    $where = ' WHERE h.destination_id = :dest';
    $params[':dest'] = $dest_filter;
}

// Fetch hotels
$sql = "SELECT h.*, d.name AS dest_name, d.location AS dest_location FROM hotels h LEFT JOIN destinations d ON h.destination_id = d.id" . $where . " ORDER BY h.rating DESC";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$hotels = $stmt->fetchAll();

// Fetch destinations for filter
$dest_stmt = $conn->query("SELECT id, name FROM destinations ORDER BY name");
$destinations = $dest_stmt->fetchAll();

require_once 'includes/header.php';
?>

    <div class="page-header">
        <div class="container">
            <h1><i class="fas fa-hotel"></i> Hotels & Accommodation</h1>
            <p>Find the best places to stay across Nepal</p>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <div class="filter-bar">
                <label for="destFilter"><i class="fas fa-filter"></i> Filter by Destination:</label>
                <form method="GET" action="hotels.php" style="display: flex; gap: 8px; align-items: center;">
                    <select name="destination" id="destFilter" onchange="this.form.submit()">
                        <option value="0">All Destinations</option>
                        <?php foreach ($destinations as $d): ?>
                        <option value="<?php echo $d['id']; ?>" <?php echo $dest_filter == $d['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($d['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </form>
                <span style="color: var(--text-light); font-size: 0.85rem;"><?php echo count($hotels); ?> hotel<?php echo count($hotels) != 1 ? 's' : ''; ?> found</span>
            </div>

            <?php if (count($hotels) > 0): ?>
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <?php foreach ($hotels as $hotel): ?>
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
                            <i class="fas fa-map-marker-alt"></i>
                            <?php echo htmlspecialchars($hotel['address']); ?> —
                            <a href="destination.php?id=<?php echo $hotel['destination_id']; ?>"><?php echo htmlspecialchars($hotel['dest_name']); ?></a>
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
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-hotel"></i>
                <h3>No hotels found</h3>
                <p>Try changing your filter or check back later.</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
