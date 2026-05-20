<?php
$page_title = 'Transportation';
require_once 'config/database.php';

$dest_filter = isset($_GET['destination']) ? intval($_GET['destination']) : 0;

$where = '';
$params = [];
if ($dest_filter > 0) {
    $where = ' WHERE t.destination_id = :dest';
    $params[':dest'] = $dest_filter;
}

$sql = "SELECT t.*, d.name AS dest_name FROM transportation t LEFT JOIN destinations d ON t.destination_id = d.id" . $where . " ORDER BY d.name, t.type";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$transport = $stmt->fetchAll();

$dest_stmt = $conn->query("SELECT id, name FROM destinations ORDER BY name");
$destinations = $dest_stmt->fetchAll();

require_once 'includes/header.php';
?>

    <div class="page-header">
        <div class="container">
            <h1><i class="fas fa-bus"></i> Transportation</h1>
            <p>Find out how to reach your favorite destinations in Nepal</p>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <div class="filter-bar">
                <label for="destFilter"><i class="fas fa-filter"></i> Filter by Destination:</label>
                <form method="GET" action="transport.php" style="display: flex; gap: 8px; align-items: center;">
                    <select name="destination" id="destFilter" onchange="this.form.submit()">
                        <option value="0">All Destinations</option>
                        <?php foreach ($destinations as $d): ?>
                        <option value="<?php echo $d['id']; ?>" <?php echo $dest_filter == $d['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($d['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </form>
                <span style="color: var(--text-light); font-size: 0.85rem;"><?php echo count($transport); ?> route<?php echo count($transport) != 1 ? 's' : ''; ?> found</span>
            </div>

            <?php if (count($transport) > 0): ?>
            <div style="display: flex; flex-direction: column; gap: 16px;">
                <?php
                $current_dest = '';
                foreach ($transport as $t):
                    if ($t['dest_name'] !== $current_dest):
                        $current_dest = $t['dest_name'];
                ?>
                <h3 style="margin-top: 16px; font-size: 1.1rem; color: var(--primary);">
                    <i class="fas fa-map-marker-alt"></i>
                    <a href="destination.php?id=<?php echo $t['destination_id']; ?>"><?php echo htmlspecialchars($current_dest); ?></a>
                </h3>
                <?php endif; ?>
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
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-bus"></i>
                <h3>No transportation options found</h3>
                <p>Try changing your filter or check back later.</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
