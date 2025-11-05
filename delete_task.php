<?php
include("db.php");
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit(); }

$id = intval($_GET["id"] ?? 0);
$user_id = intval($_SESSION["user_id"]);

$stmt = $conn->prepare("DELETE FROM tasks WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

header("Location: index.php?ok=1");
exit();
?>
