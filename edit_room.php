<?php
include 'Room.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: rooms_index.php');
    exit;
}

$roomObj = new Room();
$current = $roomObj->find($id);
if (!$current) {
    die("Room not found.");
}

$error = "";
$pageTitle = "Edit Room";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $type        = trim($_POST['type'] ?? '');
    $price       = $_POST['price_per_night'] ?? '';
    $max_guests  = $_POST['max_guests'] ?? '';
    $description = trim($_POST['description'] ?? '');

    if (empty($name) || empty($type) || empty($price) || empty($max_guests)) {
        $error = "All required fields must be filled.";
    } elseif (!is_numeric($price) || !is_numeric($max_guests)) {
        $error = "Price and Max Guests must be numbers.";
    } else {
        $roomObj->id = $id;
        $roomObj->name = $name;
        $roomObj->type = $type;
        $roomObj->price_per_night = (float)$price;
        $roomObj->max_guests = (int)$max_guests;
        $roomObj->description = $description;

        if ($roomObj->update()) {
            header('Location: rooms_index.php');
            exit;
        } else {
            $error = "Failed to update room.";
        }
    }
}

include 'admin_header.php';
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h4 mb-3">Edit Room</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Name*</label>
                <input type="text" name="name" class="form-control"
                       value="<?= htmlspecialchars($current['name']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Type*</label>
                <input type="text" name="type" class="form-control"
                       value="<?= htmlspecialchars($current['type']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Price per Night* ($)</label>
                <input type="text" name="price_per_night" class="form-control"
                       value="<?= htmlspecialchars($current['price_per_night']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Max Guests*</label>
                <input type="number" name="max_guests" class="form-control"
                       value="<?= htmlspecialchars($current['max_guests']) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($current['description']) ?></textarea>
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="rooms_index.php" class="btn btn-secondary">Cancel</a>
                <button class="btn btn-primary">Update Room</button>
            </div>
        </form>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
