<?php
include_once("../includes/db.php");
include_once("../includes/header.php");

$res = $conn->query("SELECT * FROM clients ORDER BY created_at DESC");
?>
<div class="card">
  <h2>Clients <a class="btn" href="create_client.php" style="float:right">Add Client</a></h2>
  <table>
    <thead><tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Added</th><th>Actions</th></tr></thead>
    <tbody>
    <?php while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['phone']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['created_at']) ?></td>
        <td class="actions">
          <a href="edit_client.php?id=<?= $row['id'] ?>">Edit</a>
          <a href="delete_client.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete client?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include_once("../includes/footer.php"); ?>
