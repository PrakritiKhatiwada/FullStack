<?php
require "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $stmt = $pdo->prepare(
    "INSERT INTO rooms (room_number,type,capacity,status)
     VALUES (?,?,?,'Available')"
  );
  $stmt->execute([
    $_POST['room_number'],
    $_POST['type'],
    $_POST['capacity']
  ]);
  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Room</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="page">
<h1>Add Room</h1>

<form method="post">
<label>Room Number</label>
<input name="room_number" required>

<label>Type</label>
<select name="type">
  <option>Single</option>
  <option>Double</option>
  <option>Dorm</option>
</select>

<label>Capacity</label>
<input type="number" name="capacity" required>

<button>Add</button>
</form>
</div>

</body>
</html>
