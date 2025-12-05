<?php
include_once("../includes/db.php");
include_once("../includes/header.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $notes = trim($_POST['notes']);

    $stmt = $conn->prepare("INSERT INTO clients (name, phone, email, address, notes) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss", $name, $phone, $email, $address, $notes);
    $stmt->execute();
    header("Location: clients.php");
    exit;
}
?>
<div class="card">
  <h2>Add Client</h2>
  <form method="post">
    <label>Name</label>
    <input required name="name" type="text">
    <label>Phone</label>
    <input name="phone" type="text">
    <label>Email</label>
    <input name="email" type="email">
    <label>Address</label>
    <input name="address" type="text">
    <label>Notes</label>
    <textarea name="notes" rows="4"></textarea>
    <div class="form-actions"><button class="btn" type="submit">Save Client</button></div>
  </form>
</div>
<?php include_once("../includes/footer.php"); ?>
