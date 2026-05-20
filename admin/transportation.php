<?php
require_once 'includes/auth_check.php';
require_once '../config/database.php';
$admin_page = 'Transportation';
$message = '';
$error = '';
$edit_item = null;

if (isset($_GET['delete'])) {
    $conn->prepare("DELETE FROM transportation WHERE id = :id")->execute([':id' => intval($_GET['delete'])]);
    $message = 'Transport route deleted successfully.';
}

if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM transportation WHERE id = :id");
    $stmt->execute([':id' => intval($_GET['edit'])]);
    $edit_item = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $destination_id = intval($_POST['destination_id'] ?? 0);
    $type = trim($_POST['type'] ?? '');
    $route = trim($_POST['route'] ?? '');
    $from_location = trim($_POST['from_location'] ?? '');
    $to_location = trim($_POST['to_location'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $cost = trim($_POST['cost'] ?? '');
    $frequency = trim($_POST['frequency'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $edit_id = intval($_POST['edit_id'] ?? 0);

    if (!$type || !$from_location || !$to_location || !$destination_id) {
        $error = 'Type, from, to, and destination are required.';
    } else {
        if ($edit_id > 0) {
            $stmt = $conn->prepare("UPDATE transportation SET destination_id=:did, type=:type, route=:route, from_location=:fr, to_location=:tl, duration=:dur, cost=:cost, frequency=:freq, description=:desc WHERE id=:id");
            $stmt->execute([':did'=>$destination_id, ':type'=>$type, ':route'=>$route, ':fr'=>$from_location, ':tl'=>$to_location, ':dur'=>$duration, ':cost'=>$cost, ':freq'=>$frequency, ':desc'=>$description, ':id'=>$edit_id]);
            $message = 'Transport route updated successfully.';
        } else {
            $stmt = $conn->prepare("INSERT INTO transportation (destination_id, type, route, from_location, to_location, duration, cost, frequency, description) VALUES (:did, :type, :route, :fr, :tl, :dur, :cost, :freq, :desc)");
            $stmt->execute([':did'=>$destination_id, ':type'=>$type, ':route'=>$route, ':fr'=>$from_location, ':tl'=>$to_location, ':dur'=>$duration, ':cost'=>$cost, ':freq'=>$frequency, ':desc'=>$description]);
            $message = 'Transport route added successfully.';
        }
        $edit_item = null;
    }
}

$transport = $conn->query("SELECT t.*, d.name AS dest_name FROM transportation t LEFT JOIN destinations d ON t.destination_id = d.id ORDER BY d.name, t.type")->fetchAll();
$destinations = $conn->query("SELECT id, name FROM destinations ORDER BY name")->fetchAll();

require_once 'includes/header.php';
?>

<?php if ($message): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div><?php endif; ?>

<div class="form-card" style="margin-bottom: 28px;">
    <h3><i class="fas <?php echo $edit_item ? 'fa-edit' : 'fa-plus'; ?>"></i> <?php echo $edit_item ? 'Edit' : 'Add'; ?> Transport Route</h3>
    <form method="POST">
        <?php if ($edit_item): ?><input type="hidden" name="edit_id" value="<?php echo $edit_item['id']; ?>"><?php endif; ?>
        <div class="form-row">
            <div class="form-group">
                <label for="destination_id">Destination *</label>
                <select name="destination_id" id="destination_id" required>
                    <option value="">Select Destination</option>
                    <?php foreach ($destinations as $d): ?>
                    <option value="<?php echo $d['id']; ?>" <?php echo ($edit_item && $edit_item['destination_id'] == $d['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($d['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="type">Type * (e.g. Bus, Flight, Taxi)</label>
                <input type="text" name="type" id="type" required value="<?php echo htmlspecialchars($edit_item['type'] ?? ''); ?>">
            </div>
        </div>
        <div class="form-group">
            <label for="route">Route Name</label>
            <input type="text" name="route" id="route" value="<?php echo htmlspecialchars($edit_item['route'] ?? ''); ?>">
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="from_location">From *</label>
                <input type="text" name="from_location" id="from_location" required value="<?php echo htmlspecialchars($edit_item['from_location'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="to_location">To *</label>
                <input type="text" name="to_location" id="to_location" required value="<?php echo htmlspecialchars($edit_item['to_location'] ?? ''); ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="duration">Duration</label>
                <input type="text" name="duration" id="duration" value="<?php echo htmlspecialchars($edit_item['duration'] ?? ''); ?>" placeholder="e.g. 6-7 hours">
            </div>
            <div class="form-group">
                <label for="cost">Cost</label>
                <input type="text" name="cost" id="cost" value="<?php echo htmlspecialchars($edit_item['cost'] ?? ''); ?>" placeholder="e.g. NPR 800-1500">
            </div>
        </div>
        <div class="form-group">
            <label for="frequency">Frequency</label>
            <input type="text" name="frequency" id="frequency" value="<?php echo htmlspecialchars($edit_item['frequency'] ?? ''); ?>" placeholder="e.g. Multiple daily">
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="3"><?php echo htmlspecialchars($edit_item['description'] ?? ''); ?></textarea>
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?php echo $edit_item ? 'Update' : 'Add'; ?> Route</button>
            <?php if ($edit_item): ?><a href="transportation.php" class="btn btn-outline">Cancel</a><?php endif; ?>
        </div>
    </form>
</div>

<div class="table-wrapper">
    <div class="table-header"><h3><i class="fas fa-list"></i> All Transport Routes (<?php echo count($transport); ?>)</h3></div>
    <table>
        <thead><tr><th>Type</th><th>From → To</th><th>Destination</th><th>Duration</th><th>Cost</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($transport as $t): ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($t['type']); ?></strong></td>
                <td><?php echo htmlspecialchars($t['from_location']); ?> → <?php echo htmlspecialchars($t['to_location']); ?></td>
                <td><?php echo htmlspecialchars($t['dest_name'] ?? '-'); ?></td>
                <td><?php echo htmlspecialchars($t['duration']); ?></td>
                <td><?php echo htmlspecialchars($t['cost']); ?></td>
                <td class="actions">
                    <a href="?edit=<?php echo $t['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                    <a href="?delete=<?php echo $t['id']; ?>" class="btn-delete delete-btn"><i class="fas fa-trash"></i> Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
