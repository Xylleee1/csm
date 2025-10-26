<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $condition = $_POST['condition'];
    $status = $_POST['status'];

    $conn->query("INSERT INTO apparatus (name, category, quantity, `condition`, status)
                  VALUES ('$name', '$category', '$quantity', '$condition', '$status')");
    header("Location: manage_inventory.php");
    exit;
}
?>

<div class="container mt-5">
    <div class="card shadow p-4" style="max-width: 700px; margin: 0 auto;">
        <h2 class="text-center mb-4 text-primary">Add New Apparatus</h2>
        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter apparatus name" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" placeholder="Enter category" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Quantity</label>
                <input type="number" name="quantity" class="form-control" placeholder="Enter quantity" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Condition</label>
                <select name="condition" class="form-select" required>
                    <option value="" selected disabled>Select condition</option>
                    <option value="Good">Good</option>
                    <option value="Damaged">Damaged</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="" selected disabled>Select status</option>
                    <option value="Available">Available</option>
                    <option value="Borrowed">Borrowed</option>
                </select>
            </div>
            <div class="col-12 text-center mt-3">
                <button type="submit" class="btn btn-success px-4">Add Apparatus</button>
                <a href="manage_inventory.php" class="btn btn-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
