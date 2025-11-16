<?php
include_once 'user_auth.php';

// FORCE CLEAR ADMIN SESSION IF USER IS VIEWING
if (isset($_SESSION['user_id']) && !isset($_GET['admin_view'])) {
    unset($_SESSION['admin_id']);
    unset($_SESSION['admin_username']);
    unset($_SESSION['is_admin']);
}

user_require_login();

include 'Booking.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: my_bookings.php');
    exit;
}

$bookingObj = new Booking();
$data = $bookingObj->find($id);
if (!$data) {
    die("Booking not found.");
}

// Security: Make sure user can only view their own bookings (unless admin)
$is_admin = admin_is_logged_in();
if (!$is_admin && $data['user_id'] != $_SESSION['user_id']) {
    die("Access denied. This is not your booking.");
}

// Use different headers based on who's viewing
if ($is_admin) {
    $pageTitle = "View Booking";
    include 'admin_header.php';
} else {
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>View Booking</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
    <?php include 'public_navbar.php'; ?>
    <div class="container py-5">
    <?php
}
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h4 mb-3">Booking Details</h2>

        <p><strong>ID:</strong> <?= $data['id'] ?></p>
        <p><strong>Room:</strong> <?= htmlspecialchars($data['room_name']) ?></p>
        <p><strong>Guest Name:</strong> <?= htmlspecialchars($data['guest_name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($data['guest_email']) ?></p>
        <p><strong>Guests:</strong> <?= $data['guests'] ?></p>
        <p><strong>Check-in:</strong> <?= $data['check_in'] ?></p>
        <p><strong>Check-out:</strong> <?= $data['check_out'] ?></p>
        <p><strong>Total Price:</strong> $<?= number_format($data['total_price'], 2) ?></p>
        <p><strong>Created:</strong> <?= $data['created_at'] ?></p>

        <?php if ($is_admin): ?>
            <a href="booking_index.php" class="btn btn-secondary mt-3">← Back to All Bookings</a>
        <?php else: ?>
            <a href="my_bookings.php" class="btn btn-secondary mt-3">← Back to My Bookings</a>
        <?php endif; ?>
    </div>
</div>

<?php 
if ($is_admin) {
    include 'admin_footer.php';
} else {
    echo '</div></body></html>';
}
?>