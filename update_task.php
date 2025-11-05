<?php
include("db.php");
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit(); }

$id = intval($_GET["id"] ?? 0);
$done = isset($_GET["done"]) ? intval($_GET["done"]) : 1; // 1: tamamla, 0: geri al
$user_id = intval($_SESSION["user_id"]);

$stmt = $conn->prepare("UPDATE tasks SET is_done=? WHERE id=? AND user_id=?");
$stmt->bind_param("iii", $done, $id, $user_id);
$stmt->execute();

header("Location: index.php?ok=1");
exit();
?>
