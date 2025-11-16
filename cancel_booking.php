<?php
include_once 'user_auth.php';
user_require_login();

include 'Booking.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $bookingObj = new Booking();
    $data = $bookingObj->find($id);

    if ($data && $data['user_id'] == $_SESSION['user_id']) {
        if ($data['check_in'] > date('Y-m-d')) {
            $bookingObj->id = $id;
            $bookingObj->delete();
        }
    }
}
header("Location: my_bookings.php");
exit;
?>
