<?php include("db.php");
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit(); }

$user_id = intval($_SESSION["user_id"]);

// Kullanıcıya ait görevleri çek
$stmt = $conn->prepare("SELECT id, task, is_done, created_at FROM tasks WHERE user_id=? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Görevlerim</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <span class="navbar-text text-white">Hoş geldin, <?php echo htmlspecialchars($_SESSION["username"]); ?></span>
    <a href="logout.php" class="btn btn-danger btn-sm">Çıkış Yap</a>
  </div>
</nav>

<div class="container mt-4">
  <?php if(isset($_GET["ok"])): ?>
    <div class="alert alert-success">İşlem başarılı.</div>
  <?php endif; ?>
  <?php if(isset($_GET["err"])): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($_GET["err"]); ?></div>
  <?php endif; ?>

  <form action="add_task.php" method="POST" class="input-group mb-3">
    <input type="text" name="task" class="form-control" placeholder="Yeni görev ekle..." maxlength="255" required>
    <button class="btn btn-primary">Ekle</button>
  </form>

  <ul class="list-group shadow-sm">
    <?php while ($row = $result->fetch_assoc()): ?>
      <li class="list-group-item d-flex justify-content-between align-items-center">
        <div>
          <span class="badge bg-<?php echo $row['is_done'] ? 'success' : 'secondary'; ?> me-2">
            <?php echo $row['is_done'] ? 'Tamamlandı' : 'Açık'; ?>
          </span>
          <span style="<?php echo $row['is_done'] ? 'text-decoration:line-through; opacity:.7' : '' ?>">
            <?php echo htmlspecialchars($row['task']); ?>
          </span>
          <small class="text-muted d-block"><?php echo $row['created_at']; ?></small>
        </div>
        <div class="btn-group">
          <?php if(!$row['is_done']): ?>
            <a href="update_task.php?id=<?php echo $row['id']; ?>&done=1" class="btn btn-sm btn-success">Tamamla</a>
          <?php else: ?>
            <a href="update_task.php?id=<?php echo $row['id']; ?>&done=0" class="btn btn-sm btn-warning">Geri Al</a>
          <?php endif; ?>
          <a href="delete_task.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Silmek istediğine emin misin?')">Sil</a>
        </div>
      </li>
    <?php endwhile; ?>
  </ul>
</div>
</body>
</html>
