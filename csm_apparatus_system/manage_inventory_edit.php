<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$id = $_GET['id'] ?? 0;
$result = $conn->query("SELECT * FROM apparatus WHERE apparatus_id = $id");
$row = $result->fetch_assoc();

// fallback to prevent undefined index warning
$condition = $row['condition'] ?? 'Good';
$status = $row['status'] ?? 'Available';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $condition = $_POST['condition'];
    $status = $_POST['status'];

    $conn->query("
        UPDATE apparatus 
        SET 
            name = '$name', 
            category = '$category', 
            quantity = '$quantity', 
            `condition` = '$condition', 
            status = '$status'
        WHERE apparatus_id = $id
    ");

    header("Location: manage_inventory.php");
    exit;
}
?>

<div class="container mt-5">
    <div class="card shadow p-4" style="max-width: 700px; margin: 0 auto;">
        <h2 class="text-center mb-4 text-primary fw-bold">
            <i class="bi bi-pencil-square"></i> Edit Apparatus
        </h2>

        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Name</label>
                <input type="text" name="name" class="form-control" 
                       value="<?= htmlspecialchars($row['name'] ?? ''); ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Category</label>
                <input type="text" name="category" class="form-control" 
                       value="<?= htmlspecialchars($row['category'] ?? ''); ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Quantity</label>
                <input type="number" name="quantity" class="form-control" 
                       value="<?= htmlspecialchars($row['quantity'] ?? 1); ?>" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Condition</label>
                <select name="condition" class="form-select" required>
                    <option value="Good" <?= ($condition == 'Good') ? 'selected' : ''; ?>>Good</option>
                    <option value="Damaged" <?= ($condition == 'Damaged') ? 'selected' : ''; ?>>Damaged</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Available" <?= ($status == 'Available') ? 'selected' : ''; ?>>Available</option>
                    <option value="Borrowed" <?= ($status == 'Borrowed') ? 'selected' : ''; ?>>Borrowed</option>
                </select>
            </div>

            <div class="col-12 text-center mt-4">
                <button type="submit" class="btn btn-primary px-4 me-2">
                    <i class="bi bi-save"></i> Save Changes
                </button>
                <a href="manage_inventory.php" class="btn btn-outline-secondary px-4">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
