<?php
include_once("../includes/db.php");
include_once("../includes/header.php");

// load clients and services
$clients = $conn->query("SELECT id, name FROM clients ORDER BY name");
$services = $conn->query("SELECT id, service_name, duration_minutes FROM services ORDER BY service_name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_id = (int)$_POST['client_id'];
    $service_id = (int)$_POST['service_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $status = $_POST['status'];
    $notes = trim($_POST['notes']);

    $stmt = $conn->prepare("INSERT INTO bookings (client_id, service_id, appointment_date, appointment_time, status, notes) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("iissss", $client_id, $service_id, $appointment_date, $appointment_time, $status, $notes);
    $stmt->execute();
    header("Location: bookings.php");
    exit;
}
?>
<div class="card">
  <h2>New Booking</h2>
  <form method="post">
    <label>Client</label>
    <select name="client_id" required>
      <option value="">— choose client —</option>
      <?php while($c = $clients->fetch_assoc()): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
      <?php endwhile; ?>
    </select>

    <label>Service</label>
    <select name="service_id" required>
      <option value="">— choose service —</option>
      <?php while($s = $services->fetch_assoc()): ?>
        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['service_name']) ?> (<?= $s['duration_minutes'] ?>m)</option>
      <?php endwhile; ?>
    </select>

    <div class="form-row">
      <div class="form-col">
        <label>Appointment Date</label>
        <input name="appointment_date" type="date" required>
      </div>
      <div class="form-col">
        <label>Appointment Time</label>
        <input name="appointment_time" type="time" required>
      </div>
    </div>

    <label>Status</label>
    <select name="status">
      <option>Pending</option>
      <option>Confirmed</option>
      <option>Completed</option>
      <option>Cancelled</option>
    </select>

    <label>Notes</label>
    <textarea name="notes" rows="3"></textarea>

    <div class="form-actions"><button class="btn" type="submit">Create Booking</button></div>
  </form>
</div>
<?php include_once("../includes/footer.php"); ?>
