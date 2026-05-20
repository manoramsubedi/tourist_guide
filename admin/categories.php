<?php
require_once 'includes/auth_check.php';
require_once '../config/database.php';
$admin_page = 'Categories';
$message = '';
$error = '';
$edit_item = null;

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Check if category has destinations
    $check = $conn->prepare("SELECT COUNT(*) FROM destinations WHERE category_id = :id");
    $check->execute([':id' => $id]);
    if ($check->fetchColumn() > 0) {
        $error = 'Cannot delete category — it has destinations assigned to it.';
    } else {
        $conn->prepare("DELETE FROM categories WHERE id = :id")->execute([':id' => $id]);
        $message = 'Category deleted successfully.';
    }
}

if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = :id");
    $stmt->execute([':id' => intval($_GET['edit'])]);
    $edit_item = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $icon = trim($_POST['icon'] ?? 'fa-map-marker-alt');
    $edit_id = intval($_POST['edit_id'] ?? 0);

    if (!$name) {
        $error = 'Category name is required.';
    } else {
        if ($edit_id > 0) {
            $stmt = $conn->prepare("UPDATE categories SET name=:name, description=:desc, icon=:icon WHERE id=:id");
            $stmt->execute([':name'=>$name, ':desc'=>$description, ':icon'=>$icon, ':id'=>$edit_id]);
            $message = 'Category updated successfully.';
        } else {
            $stmt = $conn->prepare("INSERT INTO categories (name, description, icon) VALUES (:name, :desc, :icon)");
            $stmt->execute([':name'=>$name, ':desc'=>$description, ':icon'=>$icon]);
            $message = 'Category added successfully.';
        }
        $edit_item = null;
    }
}

$categories = $conn->query("SELECT c.*, COUNT(d.id) AS dest_count FROM categories c LEFT JOIN destinations d ON c.id = d.category_id GROUP BY c.id ORDER BY c.name")->fetchAll();

require_once 'includes/header.php';
?>

<?php if ($message): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div><?php endif; ?>

<div class="form-card" style="margin-bottom: 28px;">
    <h3><i class="fas <?php echo $edit_item ? 'fa-edit' : 'fa-plus'; ?>"></i> <?php echo $edit_item ? 'Edit' : 'Add'; ?> Category</h3>
    <form method="POST">
        <?php if ($edit_item): ?><input type="hidden" name="edit_id" value="<?php echo $edit_item['id']; ?>"><?php endif; ?>
        <div class="form-row">
            <div class="form-group">
                <label for="name">Category Name *</label>
                <input type="text" name="name" id="name" required value="<?php echo htmlspecialchars($edit_item['name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="icon">Icon (Font Awesome class)</label>
                <input type="text" name="icon" id="icon" value="<?php echo htmlspecialchars($edit_item['icon'] ?? 'fa-map-marker-alt'); ?>" placeholder="e.g. fa-mountain">
            </div>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="2"><?php echo htmlspecialchars($edit_item['description'] ?? ''); ?></textarea>
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?php echo $edit_item ? 'Update' : 'Add'; ?> Category</button>
            <?php if ($edit_item): ?><a href="categories.php" class="btn btn-outline">Cancel</a><?php endif; ?>
        </div>
    </form>
</div>

<div class="table-wrapper">
    <div class="table-header"><h3><i class="fas fa-list"></i> All Categories (<?php echo count($categories); ?>)</h3></div>
    <table>
        <thead><tr><th>Icon</th><th>Name</th><th>Description</th><th>Destinations</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($categories as $c): ?>
            <tr>
                <td><i class="fas <?php echo htmlspecialchars($c['icon']); ?>" style="font-size: 1.2rem; color: #2563EB;"></i></td>
                <td><strong><?php echo htmlspecialchars($c['name']); ?></strong></td>
                <td><?php echo htmlspecialchars(substr($c['description'] ?? '', 0, 80)); ?></td>
                <td><?php echo $c['dest_count']; ?></td>
                <td class="actions">
                    <a href="?edit=<?php echo $c['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                    <a href="?delete=<?php echo $c['id']; ?>" class="btn-delete delete-btn"><i class="fas fa-trash"></i> Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
