<?php
include_once("../includes/db.php");
include_once("../includes/header.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['service_name']);
    $price = (float)$_POST['price'];
    $duration = (int)$_POST['duration_minutes'];
    $desc = trim($_POST['description']);
    $category = trim($_POST['category']);

    $stmt = $conn->prepare("INSERT INTO services (service_name, price, duration_minutes, description, category) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sdiss", $name, $price, $duration, $desc, $category);
    $stmt->execute();
    header("Location: services.php");
    exit;
}
?>
<div class="card">
  <h2>Add Service</h2>
  <form method="post">
    <label>Service Name</label>
    <input required name="service_name" type="text">
    <label>Price (e.g. 25.00)</label>
    <input name="price" type="text">
    <label>Duration (minutes)</label>
    <input name="duration_minutes" type="number" value="30">
    <label>Category</label>
    <input name="category" type="text" placeholder="Lash, Brow, Wax...">
    <label>Description</label>
    <textarea name="description" rows="4"></textarea>
    <div class="form-actions"><button class="btn" type="submit">Save Service</button></div>
  </form>
</div>
<?php include_once("../includes/footer.php"); ?>
