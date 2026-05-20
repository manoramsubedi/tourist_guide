<?php
require_once 'includes/auth_check.php';
require_once '../config/database.php';
$admin_page = 'Attractions';
$message = '';
$error = '';
$edit_item = null;

if (isset($_GET['delete'])) {
    $conn->prepare("DELETE FROM attractions WHERE id = :id")->execute([':id' => intval($_GET['delete'])]);
    $message = 'Attraction deleted successfully.';
}

if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM attractions WHERE id = :id");
    $stmt->execute([':id' => intval($_GET['edit'])]);
    $edit_item = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $destination_id = intval($_POST['destination_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $entry_fee = trim($_POST['entry_fee'] ?? 'Free');
    $opening_hours = trim($_POST['opening_hours'] ?? '');
    $edit_id = intval($_POST['edit_id'] ?? 0);

    if (!$name || !$destination_id) {
        $error = 'Name and destination are required.';
    } else {
        $image_path = $_POST['existing_image'] ?? '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/attractions/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name)) . '-' . time() . '.' . $ext;
            $target = $upload_dir . $filename;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $image_path = 'uploads/attractions/' . $filename;
            }
        }

        if ($edit_id > 0) {
            $stmt = $conn->prepare("UPDATE attractions SET name=:name, destination_id=:did, description=:desc, entry_fee=:ef, opening_hours=:oh, image=:img WHERE id=:id");
            $stmt->execute([':name'=>$name, ':did'=>$destination_id, ':desc'=>$description, ':ef'=>$entry_fee, ':oh'=>$opening_hours, ':img'=>$image_path, ':id'=>$edit_id]);
            $message = 'Attraction updated successfully.';
        } else {
            $stmt = $conn->prepare("INSERT INTO attractions (name, destination_id, description, entry_fee, opening_hours, image) VALUES (:name, :did, :desc, :ef, :oh, :img)");
            $stmt->execute([':name'=>$name, ':did'=>$destination_id, ':desc'=>$description, ':ef'=>$entry_fee, ':oh'=>$opening_hours, ':img'=>$image_path]);
            $message = 'Attraction added successfully.';
        }
        $edit_item = null;
    }
}

$attractions = $conn->query("SELECT a.*, d.name AS dest_name FROM attractions a LEFT JOIN destinations d ON a.destination_id = d.id ORDER BY a.name")->fetchAll();
$destinations = $conn->query("SELECT id, name FROM destinations ORDER BY name")->fetchAll();

require_once 'includes/header.php';
?>

<?php if ($message): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div><?php endif; ?>

<div class="form-card" style="margin-bottom: 28px;">
    <h3><i class="fas <?php echo $edit_item ? 'fa-edit' : 'fa-plus'; ?>"></i> <?php echo $edit_item ? 'Edit' : 'Add'; ?> Attraction</h3>
    <form method="POST" enctype="multipart/form-data">
        <?php if ($edit_item): ?>
        <input type="hidden" name="edit_id" value="<?php echo $edit_item['id']; ?>">
        <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($edit_item['image'] ?? ''); ?>">
        <?php endif; ?>
        <div class="form-row">
            <div class="form-group">
                <label for="name">Attraction Name *</label>
                <input type="text" name="name" id="name" required value="<?php echo htmlspecialchars($edit_item['name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="destination_id">Destination *</label>
                <select name="destination_id" id="destination_id" required>
                    <option value="">Select Destination</option>
                    <?php foreach ($destinations as $d): ?>
                    <option value="<?php echo $d['id']; ?>" <?php echo ($edit_item && $edit_item['destination_id'] == $d['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($d['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="3"><?php echo htmlspecialchars($edit_item['description'] ?? ''); ?></textarea>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="entry_fee">Entry Fee</label>
                <input type="text" name="entry_fee" id="entry_fee" value="<?php echo htmlspecialchars($edit_item['entry_fee'] ?? 'Free'); ?>">
            </div>
            <div class="form-group">
                <label for="opening_hours">Opening Hours</label>
                <input type="text" name="opening_hours" id="opening_hours" value="<?php echo htmlspecialchars($edit_item['opening_hours'] ?? ''); ?>" placeholder="e.g. 9:00 AM - 5:00 PM">
            </div>
        </div>
        <div class="form-group">
            <label for="image">Image</label>
            <input type="file" name="image" id="image" accept="image/*">
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?php echo $edit_item ? 'Update' : 'Add'; ?> Attraction</button>
            <?php if ($edit_item): ?><a href="attractions.php" class="btn btn-outline">Cancel</a><?php endif; ?>
        </div>
    </form>
</div>

<div class="table-wrapper">
    <div class="table-header"><h3><i class="fas fa-list"></i> All Attractions (<?php echo count($attractions); ?>)</h3></div>
    <table>
        <thead><tr><th>Image</th><th>Name</th><th>Destination</th><th>Entry Fee</th><th>Hours</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($attractions as $a): ?>
            <tr>
                <td><?php if ($a['image'] && file_exists('../' . $a['image'])): ?><img src="../<?php echo htmlspecialchars($a['image']); ?>" alt=""><?php else: ?><i class="fas fa-image" style="color: #CBD5E1;"></i><?php endif; ?></td>
                <td><strong><?php echo htmlspecialchars($a['name']); ?></strong></td>
                <td><?php echo htmlspecialchars($a['dest_name'] ?? '-'); ?></td>
                <td><?php echo htmlspecialchars($a['entry_fee']); ?></td>
                <td><?php echo htmlspecialchars($a['opening_hours'] ?? '-'); ?></td>
                <td class="actions">
                    <a href="?edit=<?php echo $a['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                    <a href="?delete=<?php echo $a['id']; ?>" class="btn-delete delete-btn"><i class="fas fa-trash"></i> Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
