<?php
include_once("../includes/db.php");
include_once("../includes/header.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM services WHERE id = ?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
$service = $res->fetch_assoc();
if (!$service) { echo "<div class='card'><p>Service not found.</p></div>"; include_once("../includes/footer.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['service_name']);
    $price = (float)$_POST['price'];
    $duration = (int)$_POST['duration_minutes'];
    $desc = trim($_POST['description']);
    $category = trim($_POST['category']);

    $u = $conn->prepare("UPDATE services SET service_name=?, price=?, duration_minutes=?, description=?, category=? WHERE id=?");
    $u->bind_param("sdissi", $name, $price, $duration, $desc, $category, $id);
    $u->execute();
    header("Location: services.php");
    exit;
}
?>
<div class="card">
  <h2>Edit Service</h2>
  <form method="post">
    <label>Service Name</label>
    <input required name="service_name" type="text" value="<?= htmlspecialchars($service['service_name']) ?>">
    <label>Price</label>
    <input name="price" type="text" value="<?= htmlspecialchars($service['price']) ?>">
    <label>Duration (minutes)</label>
    <input name="duration_minutes" type="number" value="<?= htmlspecialchars($service['duration_minutes']) ?>">
    <label>Category</label>
    <input name="category" type="text" value="<?= htmlspecialchars($service['category']) ?>">
    <label>Description</label>
    <textarea name="description" rows="4"><?= htmlspecialchars($service['description']) ?></textarea>
    <div class="form-actions"><button class="btn" type="submit">Update Service</button></div>
  </form>
</div>
<?php include_once("../includes/footer.php"); ?>
