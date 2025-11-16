<?php
include 'Room.php';

$pageTitle = "Add Room";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $type        = trim($_POST['type'] ?? '');
    $price       = $_POST['price_per_night'] ?? '';
    $max_guests  = $_POST['max_guests'] ?? '';
    $description = trim($_POST['description'] ?? '');

    if (empty($name) || empty($type) || empty($price) || empty($max_guests)) {
        $error = "Please fill in all required fields.";
    } elseif (!is_numeric($price) || !is_numeric($max_guests)) {
        $error = "Price and Max Guests must be numeric.";
    } else {
        $room = new Room();
        $room->name = $name;
        $room->type = $type;
        $room->price_per_night = (float)$price;
        $room->max_guests = (int)$max_guests;
        $room->description = $description;

        if ($room->add()) {
            header('Location: rooms_index.php');
            exit;
        } else {
            $error = "Failed to add room.";
        }
    }
}

include 'admin_header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h4 mb-3">Add Room</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Name*</label>
                <input type="text" name="name" class="form-control"
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Type*</label>
                <input type="text" name="type" class="form-control"
                       value="<?= htmlspecialchars($_POST['type'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Price per Night* ($)</label>
                <input type="text" name="price_per_night" class="form-control"
                       value="<?= htmlspecialchars($_POST['price_per_night'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Max Guests*</label>
                <input type="number" name="max_guests" class="form-control"
                       value="<?= htmlspecialchars($_POST['max_guests'] ?? '') ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="rooms_index.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Room</button>
            </div>
        </form>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
