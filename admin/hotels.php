<?php
require_once 'includes/auth_check.php';
require_once '../config/database.php';
$admin_page = 'Hotels';
$message = '';
$error = '';
$edit_item = null;

if (isset($_GET['delete'])) {
    $conn->prepare("DELETE FROM hotels WHERE id = :id")->execute([':id' => intval($_GET['delete'])]);
    $message = 'Hotel deleted successfully.';
}

if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM hotels WHERE id = :id");
    $stmt->execute([':id' => intval($_GET['edit'])]);
    $edit_item = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $destination_id = intval($_POST['destination_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $price_range = trim($_POST['price_range'] ?? '');
    $rating = floatval($_POST['rating'] ?? 0);
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $website = trim($_POST['website'] ?? '');
    $edit_id = intval($_POST['edit_id'] ?? 0);

    if (!$name || !$destination_id) {
        $error = 'Name and destination are required.';
    } else {
        $image_path = $_POST['existing_image'] ?? '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = '../uploads/hotels/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name)) . '-' . time() . '.' . $ext;
            $target = $upload_dir . $filename;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $image_path = 'uploads/hotels/' . $filename;
            }
        }

        if ($edit_id > 0) {
            $stmt = $conn->prepare("UPDATE hotels SET name=:name, destination_id=:did, description=:desc, address=:addr, price_range=:pr, rating=:rat, phone=:ph, email=:em, website=:web, image=:img WHERE id=:id");
            $stmt->execute([':name'=>$name, ':did'=>$destination_id, ':desc'=>$description, ':addr'=>$address, ':pr'=>$price_range, ':rat'=>$rating, ':ph'=>$phone, ':em'=>$email, ':web'=>$website, ':img'=>$image_path, ':id'=>$edit_id]);
            $message = 'Hotel updated successfully.';
        } else {
            $stmt = $conn->prepare("INSERT INTO hotels (name, destination_id, description, address, price_range, rating, phone, email, website, image) VALUES (:name, :did, :desc, :addr, :pr, :rat, :ph, :em, :web, :img)");
            $stmt->execute([':name'=>$name, ':did'=>$destination_id, ':desc'=>$description, ':addr'=>$address, ':pr'=>$price_range, ':rat'=>$rating, ':ph'=>$phone, ':em'=>$email, ':web'=>$website, ':img'=>$image_path]);
            $message = 'Hotel added successfully.';
        }
        $edit_item = null;
    }
}

$hotels = $conn->query("SELECT h.*, d.name AS dest_name FROM hotels h LEFT JOIN destinations d ON h.destination_id = d.id ORDER BY h.name")->fetchAll();
$destinations = $conn->query("SELECT id, name FROM destinations ORDER BY name")->fetchAll();

require_once 'includes/header.php';
?>

<?php if ($message): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div><?php endif; ?>

<div class="form-card" style="margin-bottom: 28px;">
    <h3><i class="fas <?php echo $edit_item ? 'fa-edit' : 'fa-plus'; ?>"></i> <?php echo $edit_item ? 'Edit' : 'Add'; ?> Hotel</h3>
    <form method="POST" enctype="multipart/form-data">
        <?php if ($edit_item): ?>
        <input type="hidden" name="edit_id" value="<?php echo $edit_item['id']; ?>">
        <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($edit_item['image'] ?? ''); ?>">
        <?php endif; ?>
        <div class="form-row">
            <div class="form-group">
                <label for="name">Hotel Name *</label>
                <input type="text" name="name" id="name" required value="<?php echo htmlspecialchars($edit_item['name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="destination_id">Destination *</label>
                <select name="destination_id" id="destination_id" required>
                    <option value="">Select Destination</option>
                    <?php foreach ($destinations as $d): ?>
                    <option value="<?php echo $d['id']; ?>" <?php echo ($edit_item && $edit_item['destination_id'] == $d['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($d['name']); ?>
                    </option>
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
                <label for="address">Address</label>
                <input type="text" name="address" id="address" value="<?php echo htmlspecialchars($edit_item['address'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="price_range">Price Range</label>
                <input type="text" name="price_range" id="price_range" value="<?php echo htmlspecialchars($edit_item['price_range'] ?? ''); ?>" placeholder="e.g. $50 - $150/night">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="rating">Rating (0-5)</label>
                <input type="number" name="rating" id="rating" min="0" max="5" step="0.1" value="<?php echo htmlspecialchars($edit_item['rating'] ?? '0'); ?>">
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" name="phone" id="phone" value="<?php echo htmlspecialchars($edit_item['phone'] ?? ''); ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($edit_item['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" name="image" id="image" accept="image/*">
            </div>
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?php echo $edit_item ? 'Update' : 'Add'; ?> Hotel</button>
            <?php if ($edit_item): ?><a href="hotels.php" class="btn btn-outline">Cancel</a><?php endif; ?>
        </div>
    </form>
</div>

<div class="table-wrapper">
    <div class="table-header"><h3><i class="fas fa-list"></i> All Hotels (<?php echo count($hotels); ?>)</h3></div>
    <table>
        <thead><tr><th>Image</th><th>Name</th><th>Destination</th><th>Price</th><th>Rating</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($hotels as $h): ?>
            <tr>
                <td><?php if ($h['image'] && file_exists('../' . $h['image'])): ?><img src="../<?php echo htmlspecialchars($h['image']); ?>" alt=""><?php else: ?><i class="fas fa-image" style="color: #CBD5E1;"></i><?php endif; ?></td>
                <td><strong><?php echo htmlspecialchars($h['name']); ?></strong></td>
                <td><?php echo htmlspecialchars($h['dest_name'] ?? '-'); ?></td>
                <td><?php echo htmlspecialchars($h['price_range']); ?></td>
                <td><i class="fas fa-star" style="color: #F59E0B;"></i> <?php echo number_format($h['rating'], 1); ?></td>
                <td class="actions">
                    <a href="?edit=<?php echo $h['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                    <a href="?delete=<?php echo $h['id']; ?>" class="btn-delete delete-btn"><i class="fas fa-trash"></i> Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
