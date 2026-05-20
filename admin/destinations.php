<?php
require_once 'includes/auth_check.php';
require_once '../config/database.php';
$admin_page = 'Destinations';
$message = '';
$error = '';
$edit_dest = null;

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM destinations WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $message = 'Destination deleted successfully.';
}

// Handle Edit - fetch data
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM destinations WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $edit_dest = $stmt->fetch();
}

// Handle Add / Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $district = trim($_POST['district'] ?? '');
    $best_time = trim($_POST['best_time'] ?? '');
    $altitude = trim($_POST['altitude'] ?? '');
    $entry_fee = trim($_POST['entry_fee'] ?? 'Free');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
    $edit_id = intval($_POST['edit_id'] ?? 0);

    if (!$name || !$description || !$location) {
        $error = 'Name, description, and location are required.';
    } else {
        // Handle image upload
        $image_path = $_POST['existing_image'] ?? '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/destinations/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = $slug . '-' . time() . '.' . $ext;
            $target = $upload_dir . $filename;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $image_path = 'uploads/destinations/' . $filename;
            }
        }

        if ($edit_id > 0) {
            $stmt = $conn->prepare("UPDATE destinations SET name=:name, slug=:slug, category_id=:cat, description=:desc, location=:loc, district=:dist, best_time=:bt, altitude=:alt, entry_fee=:ef, featured=:feat, image=:img WHERE id=:id");
            $stmt->execute([':name'=>$name, ':slug'=>$slug, ':cat'=>$category_id, ':desc'=>$description, ':loc'=>$location, ':dist'=>$district, ':bt'=>$best_time, ':alt'=>$altitude, ':ef'=>$entry_fee, ':feat'=>$featured, ':img'=>$image_path, ':id'=>$edit_id]);
            $message = 'Destination updated successfully.';
        } else {
            $stmt = $conn->prepare("INSERT INTO destinations (name, slug, category_id, description, location, district, best_time, altitude, entry_fee, featured, image) VALUES (:name, :slug, :cat, :desc, :loc, :dist, :bt, :alt, :ef, :feat, :img)");
            $stmt->execute([':name'=>$name, ':slug'=>$slug, ':cat'=>$category_id, ':desc'=>$description, ':loc'=>$location, ':dist'=>$district, ':bt'=>$best_time, ':alt'=>$altitude, ':ef'=>$entry_fee, ':feat'=>$featured, ':img'=>$image_path]);
            $message = 'Destination added successfully.';
        }
        $edit_dest = null;
    }
}

// Fetch all destinations
$destinations = $conn->query("SELECT d.*, c.name AS category_name FROM destinations d LEFT JOIN categories c ON d.category_id = c.id ORDER BY d.name")->fetchAll();
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetchAll();

require_once 'includes/header.php';
?>

<?php if ($message): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div><?php endif; ?>

<!-- Add/Edit Form -->
<div class="form-card" style="margin-bottom: 28px;">
    <h3><i class="fas <?php echo $edit_dest ? 'fa-edit' : 'fa-plus'; ?>"></i> <?php echo $edit_dest ? 'Edit' : 'Add'; ?> Destination</h3>
    <form method="POST" enctype="multipart/form-data">
        <?php if ($edit_dest): ?>
        <input type="hidden" name="edit_id" value="<?php echo $edit_dest['id']; ?>">
        <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($edit_dest['image'] ?? ''); ?>">
        <?php endif; ?>
        <div class="form-row">
            <div class="form-group">
                <label for="name">Destination Name *</label>
                <input type="text" name="name" id="name" required value="<?php echo htmlspecialchars($edit_dest['name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id">
                    <option value="0">Select Category</option>
                    <?php foreach ($categories as $c): ?>
                    <option value="<?php echo $c['id']; ?>" <?php echo ($edit_dest && $edit_dest['category_id'] == $c['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($c['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label for="description">Description *</label>
            <textarea name="description" id="description" rows="4" required><?php echo htmlspecialchars($edit_dest['description'] ?? ''); ?></textarea>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="location">Location *</label>
                <input type="text" name="location" id="location" required value="<?php echo htmlspecialchars($edit_dest['location'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="district">District</label>
                <input type="text" name="district" id="district" value="<?php echo htmlspecialchars($edit_dest['district'] ?? ''); ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="best_time">Best Time to Visit</label>
                <input type="text" name="best_time" id="best_time" value="<?php echo htmlspecialchars($edit_dest['best_time'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="altitude">Altitude</label>
                <input type="text" name="altitude" id="altitude" value="<?php echo htmlspecialchars($edit_dest['altitude'] ?? ''); ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="entry_fee">Entry Fee</label>
                <input type="text" name="entry_fee" id="entry_fee" value="<?php echo htmlspecialchars($edit_dest['entry_fee'] ?? 'Free'); ?>">
            </div>
            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" name="image" id="image" accept="image/*">
            </div>
        </div>
        <div class="form-group">
            <label><input type="checkbox" name="featured" value="1" <?php echo ($edit_dest && $edit_dest['featured']) ? 'checked' : ''; ?>> Featured Destination</label>
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?php echo $edit_dest ? 'Update' : 'Add'; ?> Destination</button>
            <?php if ($edit_dest): ?>
            <a href="destinations.php" class="btn btn-outline">Cancel</a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Destinations Table -->
<div class="table-wrapper">
    <div class="table-header">
        <h3><i class="fas fa-list"></i> All Destinations (<?php echo count($destinations); ?>)</h3>
    </div>
    <table>
        <thead>
            <tr><th>Image</th><th>Name</th><th>Category</th><th>Location</th><th>Featured</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($destinations as $d): ?>
            <tr>
                <td>
                    <?php if ($d['image'] && file_exists('../' . $d['image'])): ?>
                        <img src="../<?php echo htmlspecialchars($d['image']); ?>" alt="">
                    <?php else: ?>
                        <i class="fas fa-image" style="color: #CBD5E1;"></i>
                    <?php endif; ?>
                </td>
                <td><strong><?php echo htmlspecialchars($d['name']); ?></strong></td>
                <td><?php echo htmlspecialchars($d['category_name'] ?? '-'); ?></td>
                <td><?php echo htmlspecialchars($d['location']); ?></td>
                <td><?php echo $d['featured'] ? '<i class="fas fa-check-circle" style="color: var(--success);"></i>' : '<i class="fas fa-times-circle" style="color: #CBD5E1;"></i>'; ?></td>
                <td class="actions">
                    <a href="?edit=<?php echo $d['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                    <a href="?delete=<?php echo $d['id']; ?>" class="btn-delete delete-btn"><i class="fas fa-trash"></i> Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
