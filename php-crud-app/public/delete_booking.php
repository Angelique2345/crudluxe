<?php
include_once("../includes/db.php");
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
}
header("Location: bookings.php");
exit;
