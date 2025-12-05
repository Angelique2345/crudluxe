<?php
include_once("../includes/db.php");
include_once("../includes/header.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
$booking = $res->fetch_assoc();
if (!$booking) { echo "<div class='card'><p>Booking not found.</p></div>"; include_once("../includes/footer.php"); exit; }

$clients = $conn->query("SELECT id, name FROM clients ORDER BY name");
$services = $conn->query("SELECT id, service_name, duration_minutes FROM services ORDER BY service_name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_id = (int)$_POST['client_id'];
    $service_id = (int)$_POST['service_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $status = $_POST['status'];
    $notes = trim($_POST['notes']);

    $u = $conn->prepare("UPDATE bookings SET client_id=?, service_id=?, appointment_date=?, appointment_time=?, status=?, notes=? WHERE id=?");
    $u->bind_param("iisss si", $client_id, $service_id, $appointment_date, $appointment_time, $status, $notes, $id);
    // correction below to proper types:
    $u = $conn->prepare("UPDATE bookings SET client_id=?, service_id=?, appointment_date=?, appointment_time=?, status=?, notes=? WHERE id=?");
    $u->bind_param("iissssi", $client_id, $service_id, $appointment_date, $appointment_time, $status, $notes, $id);
    $u->execute();
    header("Location: bookings.php");
    exit;
}
?>
<div class="card">
  <h2>Edit Booking</h2>
  <form method="post">
    <label>Client</label>
    <select name="client_id" required>
      <?php while($c = $clients->fetch_assoc()): ?>
        <option value="<?= $c['id'] ?>" <?= $c['id']==$booking['client_id'] ? 'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option>
      <?php endwhile; ?>
    </select>

    <label>Service</label>
    <select name="service_id" required>
      <?php while($s = $services->fetch_assoc()): ?>
        <option value="<?= $s['id'] ?>" <?= $s['id']==$booking['service_id'] ? 'selected':'' ?>><?= htmlspecialchars($s['service_name']) ?> (<?= $s['duration_minutes'] ?>m)</option>
      <?php endwhile; ?>
    </select>

    <div class="form-row">
      <div class="form-col">
        <label>Appointment Date</label>
        <input name="appointment_date" type="date" value="<?= htmlspecialchars($booking['appointment_date']) ?>" required>
      </div>
      <div class="form-col">
        <label>Appointment Time</label>
        <input name="appointment_time" type="time" value="<?= htmlspecialchars($booking['appointment_time']) ?>" required>
      </div>
    </div>

    <label>Status</label>
    <select name="status">
      <option <?= $booking['status']=='Pending' ? 'selected':'' ?>>Pending</option>
      <option <?= $booking['status']=='Confirmed' ? 'selected':'' ?>>Confirmed</option>
      <option <?= $booking['status']=='Completed' ? 'selected':'' ?>>Completed</option>
      <option <?= $booking['status']=='Cancelled' ? 'selected':'' ?>>Cancelled</option>
    </select>

    <label>Notes</label>
    <textarea name="notes" rows="3"><?= htmlspecialchars($booking['notes']) ?></textarea>

    <div class="form-actions"><button class="btn" type="submit">Update Booking</button></div>
  </form>
</div>
<?php include_once("../includes/footer.php"); ?>
