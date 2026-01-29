<?php
require "../config/db.php";
$rooms = $pdo->query("SELECT * FROM rooms")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Hostel Rooms</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="page">
<h1>Hostel Room List</h1>

<div class="top-actions">
  <a href="add.php">Add Room</a>
  <a href="search.php">Search</a>
</div>

<div class="rooms-container">
<?php foreach($rooms as $room): ?>
<div class="room-card">
  <h2><?= htmlspecialchars($room['room_number']) ?> (<?= htmlspecialchars($room['type']) ?>)</h2>
  <p><strong>Capacity:</strong> <?= htmlspecialchars($room['capacity']) ?></p>
  <p class="status <?= $room['status'] ?>"><?= $room['status'] ?></p>

  <ul class="facilities">
    <li>WiFi 24/7</li>
    <li>4 meals/day</li>
    <li>Laundry Service</li>
    <li>High Hygiene</li>
    <li>Comfortable Bedding</li>
  </ul>

  <div class="actions">
    <a href="edit.php?id=<?= $room['id'] ?>">Edit</a>
    <a href="delete.php?id=<?= $room['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
  </div>
</div>
<?php endforeach; ?>
</div>
</div>

</body>
</html>
