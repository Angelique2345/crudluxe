<?php
include_once("../includes/db.php");
include_once("../includes/header.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
$client = $res->fetch_assoc();
if (!$client) { echo "<div class='card'><p>Client not found.</p></div>"; include_once("../includes/footer.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $notes = trim($_POST['notes']);

    $u = $conn->prepare("UPDATE clients SET name=?, phone=?, email=?, address=?, notes=? WHERE id=?");
    $u->bind_param("sssssi", $name, $phone, $email, $address, $notes, $id);
    $u->execute();
    header("Location: clients.php");
    exit;
}
?>
<div class="card">
  <h2>Edit Client</h2>
  <form method="post">
    <label>Name</label>
    <input required name="name" type="text" value="<?= htmlspecialchars($client['name']) ?>">
    <label>Phone</label>
    <input name="phone" type="text" value="<?= htmlspecialchars($client['phone']) ?>">
    <label>Email</label>
    <input name="email" type="email" value="<?= htmlspecialchars($client['email']) ?>">
    <label>Address</label>
    <input name="address" type="text" value="<?= htmlspecialchars($client['address']) ?>">
    <label>Notes</label>
    <textarea name="notes" rows="4"><?= htmlspecialchars($client['notes']) ?></textarea>
    <div class="form-actions"><button class="btn" type="submit">Update Client</button></div>
  </form>
</div>
<?php include_once("../includes/footer.php"); ?>
