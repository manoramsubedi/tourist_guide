<?php
require_once 'config/database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) { header('Location: destinations.php'); exit; }

// Fetch destination
$stmt = $conn->prepare("SELECT d.*, c.name AS category_name FROM destinations d LEFT JOIN categories c ON d.category_id = c.id WHERE d.id = :id");
$stmt->execute([':id' => $id]);
$dest = $stmt->fetch();
if (!$dest) { header('Location: destinations.php'); exit; }

$page_title = $dest['name'];

// Fetch gallery images
$img_stmt = $conn->prepare("SELECT * FROM destination_images WHERE destination_id = :id ORDER BY sort_order");
$img_stmt->execute([':id' => $id]);
$images = $img_stmt->fetchAll();

// Fetch hotels
$hotel_stmt = $conn->prepare("SELECT * FROM hotels WHERE destination_id = :id ORDER BY rating DESC");
$hotel_stmt->execute([':id' => $id]);
$hotels = $hotel_stmt->fetchAll();

// Fetch transportation
$trans_stmt = $conn->prepare("SELECT * FROM transportation WHERE destination_id = :id ORDER BY type");
$trans_stmt->execute([':id' => $id]);
$transport = $trans_stmt->fetchAll();

// Fetch attractions
$attr_stmt = $conn->prepare("SELECT * FROM attractions WHERE destination_id = :id ORDER BY name");
$attr_stmt->execute([':id' => $id]);
$attractions = $attr_stmt->fetchAll();

require_once 'includes/header.php';
?>

    <!-- Detail Hero -->
    <div class="detail-hero">
        <div class="detail-hero-bg">
            <?php if ($dest['image'] && file_exists($dest['image'])): ?>
                <img src="<?php echo htmlspecialchars($dest['image']); ?>" alt="<?php echo htmlspecialchars($dest['name']); ?>">
            <?php endif; ?>
        </div>
        <div class="detail-hero-content">
            <div class="container">
                <div class="breadcrumb">
                    <a href="index.php">Home</a> <span>/</span>
                    <a href="destinations.php">Destinations</a> <span>/</span>
                    <span><?php echo htmlspecialchars($dest['name']); ?></span>
                </div>
                <h1><?php echo htmlspecialchars($dest['name']); ?></h1>
                <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($dest['location']); ?>, <?php echo htmlspecialchars($dest['district']); ?></p>
            </div>
        </div>
    </div>

    <!-- Detail Content -->
    <div class="container">
        <div class="detail-layout">
            <div class="detail-main">

                <!-- About -->
                <div class="detail-section">
                    <h2><i class="fas fa-info-circle"></i> About this Destination</h2>
                    <p style="line-height: 1.8; color: var(--text-light);"><?php echo nl2br(htmlspecialchars($dest['description'])); ?></p>
                </div>

                <!-- Image Gallery -->
                <?php if (count($images) > 0): ?>
                <div class="detail-section">
                    <h2><i class="fas fa-images"></i> Photo Gallery</h2>
                    <div class="gallery-grid">
                        <?php foreach ($images as $img): ?>
                        <div class="gallery-item">
                            <?php if (file_exists($img['image_path'])): ?>
                                <img src="<?php echo htmlspecialchars($img['image_path']); ?>" alt="<?php echo htmlspecialchars($img['caption'] ?? $dest['name']); ?>">
                            <?php else: ?>
                                <div class="placeholder-icon" style="background: var(--primary-light);"><i class="fas fa-image"></i></div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Hotels -->
                <?php if (count($hotels) > 0): ?>
                <div class="detail-section">
                    <h2><i class="fas fa-hotel"></i> Hotels & Accommodation</h2>
                    <div style="display: flex; flex-direction: column; gap: 16px;">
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
                                <div class="hotel-location"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($hotel['address']); ?></div>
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

                <!-- Transportation -->
                <?php if (count($transport) > 0): ?>
                <div class="detail-section">
                    <h2><i class="fas fa-route"></i> How to Get There</h2>
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <?php foreach ($transport as $t): ?>
                        <div class="transport-card">
                            <div class="transport-header">
                                <span class="transport-type">
                                    <i class="fas <?php
                                        $icon = 'fa-bus';
                                        if (stripos($t['type'], 'flight') !== false || stripos($t['type'], 'fly') !== false) $icon = 'fa-plane';
                                        elseif (stripos($t['type'], 'taxi') !== false || stripos($t['type'], 'car') !== false || stripos($t['type'], 'private') !== false) $icon = 'fa-car';
                                        echo $icon;
                                    ?>"></i>
                                    <?php echo htmlspecialchars($t['type']); ?>
                                </span>
                                <span class="transport-cost"><?php echo htmlspecialchars($t['cost']); ?></span>
                            </div>
                            <div class="transport-route">
                                <div class="from-to">
                                    <span><?php echo htmlspecialchars($t['from_location']); ?></span>
                                    <span class="arrow"><i class="fas fa-long-arrow-alt-right"></i></span>
                                    <span><?php echo htmlspecialchars($t['to_location']); ?></span>
                                </div>
                            </div>
                            <div class="transport-details">
                                <span><i class="fas fa-clock"></i> <?php echo htmlspecialchars($t['duration']); ?></span>
                                <span><i class="fas fa-sync-alt"></i> <?php echo htmlspecialchars($t['frequency']); ?></span>
                            </div>
                            <?php if ($t['description']): ?>
                            <p style="margin-top: 10px; font-size: 0.85rem; color: var(--text-light);"><?php echo htmlspecialchars($t['description']); ?></p>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Attractions -->
                <?php if (count($attractions) > 0): ?>
                <div class="detail-section">
                    <h2><i class="fas fa-star"></i> Nearby Attractions</h2>
                    <div class="card-grid" style="grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));">
                        <?php foreach ($attractions as $attr): ?>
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
                                    <span><i class="fas fa-ticket-alt"></i> <?php echo htmlspecialchars($attr['entry_fee']); ?></span>
                                    <?php if ($attr['opening_hours']): ?>
                                    <span><i class="fas fa-clock"></i> <?php echo htmlspecialchars($attr['opening_hours']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

            </div>

            <!-- Sidebar -->
            <div class="detail-sidebar">
                <div class="sidebar-card">
                    <h3><i class="fas fa-info-circle"></i> Quick Info</h3>
                    <ul class="info-list">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <div><strong>Location</strong><?php echo htmlspecialchars($dest['location']); ?>, <?php echo htmlspecialchars($dest['district']); ?></div>
                        </li>
                        <li>
                            <i class="fas fa-mountain"></i>
                            <div><strong>Altitude</strong><?php echo htmlspecialchars($dest['altitude']); ?></div>
                        </li>
                        <li>
                            <i class="fas fa-calendar-alt"></i>
                            <div><strong>Best Time to Visit</strong><?php echo htmlspecialchars($dest['best_time']); ?></div>
                        </li>
                        <li>
                            <i class="fas fa-ticket-alt"></i>
                            <div><strong>Entry Fee</strong><?php echo htmlspecialchars($dest['entry_fee']); ?></div>
                        </li>
                        <li>
                            <i class="fas fa-tag"></i>
                            <div><strong>Category</strong><?php echo htmlspecialchars($dest['category_name'] ?? 'General'); ?></div>
                        </li>
                    </ul>
                </div>

                <?php if (count($hotels) > 0): ?>
                <div class="sidebar-card">
                    <h3><i class="fas fa-hotel"></i> Hotels (<?php echo count($hotels); ?>)</h3>
                    <ul class="info-list">
                        <?php foreach (array_slice($hotels, 0, 3) as $h): ?>
                        <li>
                            <i class="fas fa-bed"></i>
                            <div>
                                <strong><?php echo htmlspecialchars($h['name']); ?></strong>
                                <?php echo htmlspecialchars($h['price_range']); ?>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Lightbox -->
    <div class="lightbox" id="lightbox">
        <button class="lightbox-close" id="lightboxClose"><i class="fas fa-times"></i></button>
        <button class="lightbox-nav lightbox-prev" id="lightboxPrev"><i class="fas fa-chevron-left"></i></button>
        <img src="" alt="Gallery Image" id="lightboxImg">
        <button class="lightbox-nav lightbox-next" id="lightboxNext"><i class="fas fa-chevron-right"></i></button>
    </div>

<?php require_once 'includes/footer.php'; ?>
