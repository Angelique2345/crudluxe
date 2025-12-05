<?php
include_once("../includes/db.php");
include_once("../includes/header.php");

$q = "SELECT b.*, c.name AS client_name, s.service_name AS service_name
      FROM bookings b
      JOIN clients c ON b.client_id = c.id
      JOIN services s ON b.service_id = s.id
      ORDER BY b.appointment_date DESC, b.appointment_time DESC";
$res = $conn->query($q);
?>
<div class="card">
  <h2>Bookings <a class="btn" href="create_booking.php" style="float:right">New Booking</a></h2>
  <table>
    <thead><tr><th>ID</th><th>Client</th><th>Service</th><th>Date</th><th>Time</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['client_name']) ?></td>
        <td><?= htmlspecialchars($row['service_name']) ?></td>
        <td><?= htmlspecialchars($row['appointment_date']) ?></td>
        <td><?= htmlspecialchars(substr($row['appointment_time'],0,5)) ?></td>
        <td><?= htmlspecialchars($row['status']) ?></td>
        <td class="actions">
          <a href="edit_booking.php?id=<?= $row['id'] ?>">Edit</a>
          <a href="delete_booking.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete booking?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include_once("../includes/footer.php"); ?>
