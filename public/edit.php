<?php
require "../config/db.php";

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id=?");
$stmt->execute([$id]);
$room = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $update = $pdo->prepare(
    "UPDATE rooms SET type=?, capacity=?, status=? WHERE id=?"
  );
  $update->execute([
    $_POST['type'],
    $_POST['capacity'],
    $_POST['status'],
    $id
  ]);
  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Room</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="page">
<h1>Edit Room</h1>

<form method="post">
<label>Type</label>
<input name="type" value="<?= $room['type'] ?>">

<label>Capacity</label>
<input type="number" name="capacity" value="<?= $room['capacity'] ?>">

<label>Status</label>
<select name="status">
  <option <?= $room['status']=="Available"?"selected":"" ?>>Available</option>
  <option <?= $room['status']=="Booked"?"selected":"" ?>>Booked</option>
</select>

<button>Update</button>
</form>
</div>

</body>
</html>
