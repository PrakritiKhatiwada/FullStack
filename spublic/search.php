<?php
require "../config/db.php";
$q = $_GET['q'] ?? '';

$stmt = $pdo->prepare(
  "SELECT * FROM rooms
   WHERE room_number LIKE ?
   OR type LIKE ?
   OR status LIKE ?"
);
$stmt->execute(["%$q%","%$q%","%$q%"]);
$rooms = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Search Rooms</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="page">
<h1>Search Rooms</h1>

<form>
<input name="q" placeholder="Search..." value="<?= htmlspecialchars($q) ?>">
<button>Search</button>
</form>

<table>
<tr><th>Room</th><th>Type</th><th>Status</th></tr>
<?php foreach($rooms as $r): ?>
<tr>
<td><?= $r['room_number'] ?></td>
<td><?= $r['type'] ?></td>
<td><?= $r['status'] ?></td>
</tr>
<?php endforeach ?>
</table>
</div>

</body>
</html>
