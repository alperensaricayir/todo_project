<?php
include("db.php");
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit(); }

$task = trim($_POST["task"] ?? "");
if ($task === "") { header("Location: index.php?err=Boş görev eklenemez"); exit(); }

$user_id = intval($_SESSION["user_id"]);

$stmt = $conn->prepare("INSERT INTO tasks (user_id, task) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $task);
if ($stmt->execute()) {
    header("Location: index.php?ok=1");
} else {
    header("Location: index.php?err=Kayıt başarısız");
}
exit();
?>
