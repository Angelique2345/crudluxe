<?php
include_once("../includes/db.php");
include_once("../includes/header.php");

$res = $conn->query("SELECT * FROM services ORDER BY created_at DESC");
?>
<div class="card">
  <h2>Services <a class="btn" href="create_service.php" style="float:right">Add Service</a></h2>
  <table>
    <thead><tr><th>ID</th><th>Service</th><th>Price</th><th>Duration</th><th>Category</th><th>Actions</th></tr></thead>
    <tbody>
    <?php while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['service_name']) ?></td>
        <td><?= htmlspecialchars($row['price']) ?></td>
        <td><?= htmlspecialchars($row['duration_minutes']) ?> min</td>
        <td><?= htmlspecialchars($row['category']) ?></td>
        <td class="actions">
          <a href="edit_service.php?id=<?= $row['id'] ?>">Edit</a>
          <a href="delete_service.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete service?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include_once("../includes/footer.php"); ?>
