<?php
require_once 'includes/auth_check.php';
require_once '../config/database.php';
$admin_page = 'Dashboard';

$dest_count = $conn->query("SELECT COUNT(*) FROM destinations")->fetchColumn();
$hotel_count = $conn->query("SELECT COUNT(*) FROM hotels")->fetchColumn();
$transport_count = $conn->query("SELECT COUNT(*) FROM transportation")->fetchColumn();
$attraction_count = $conn->query("SELECT COUNT(*) FROM attractions")->fetchColumn();
$category_count = $conn->query("SELECT COUNT(*) FROM categories")->fetchColumn();

// Recent destinations
$recent = $conn->query("SELECT * FROM destinations ORDER BY created_at DESC LIMIT 5")->fetchAll();

require_once 'includes/header.php';
?>

<div class="dash-grid">
    <div class="dash-card">
        <div class="dash-card-icon blue"><i class="fas fa-map-marked-alt"></i></div>
        <div class="dash-card-info">
            <h3><?php echo $dest_count; ?></h3>
            <p>Destinations</p>
        </div>
    </div>
    <div class="dash-card">
        <div class="dash-card-icon amber"><i class="fas fa-hotel"></i></div>
        <div class="dash-card-info">
            <h3><?php echo $hotel_count; ?></h3>
            <p>Hotels</p>
        </div>
    </div>
    <div class="dash-card">
        <div class="dash-card-icon green"><i class="fas fa-bus"></i></div>
        <div class="dash-card-info">
            <h3><?php echo $transport_count; ?></h3>
            <p>Transport Routes</p>
        </div>
    </div>
    <div class="dash-card">
        <div class="dash-card-icon red"><i class="fas fa-star"></i></div>
        <div class="dash-card-info">
            <h3><?php echo $attraction_count; ?></h3>
            <p>Attractions</p>
        </div>
    </div>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h3><i class="fas fa-clock"></i> Recently Added Destinations</h3>
        <a href="destinations.php" class="btn btn-outline btn-sm"><i class="fas fa-eye"></i> View All</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Location</th>
                <th>District</th>
                <th>Featured</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recent as $dest): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($dest['name']); ?></strong></td>
                <td><?php echo htmlspecialchars($dest['location']); ?></td>
                <td><?php echo htmlspecialchars($dest['district']); ?></td>
                <td><?php echo $dest['featured'] ? '<span style="color: var(--success);"><i class="fas fa-check-circle"></i></span>' : '<span style="color: var(--text-light);"><i class="fas fa-times-circle"></i></span>'; ?></td>
                <td><?php echo date('M d, Y', strtotime($dest['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
