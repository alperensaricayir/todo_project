<?php include("db.php"); ?>
<?php
if (isset($_SESSION["user_id"])) { header("Location: index.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username=?");
    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();
    }

    if (!empty($user) && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        header("Location: index.php");
        exit();
    } else {
        $error = "Kullanıcı adı veya şifre hatalı!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Giriş Yap</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container p-4" style="max-width:480px;">
  <h3 class="mb-3">Giriş Yap</h3>
  <?php if(isset($_GET["registered"])): ?>
    <div class="alert alert-success">Kayıt başarılı! Şimdi giriş yap.</div>
  <?php endif; ?>
  <?php if(isset($error)) echo "<div class='alert alert-danger'>".htmlspecialchars($error)."</div>"; ?>
  <form method="POST" class="card card-body shadow-sm">
    <label class="form-label">Kullanıcı Adı</label>
    <input type="text" name="username" class="form-control mb-3" required>
    <label class="form-label">Şifre</label>
    <input type="password" name="password" class="form-control mb-3" required>
    <button class="btn btn-success w-100">Giriş</button>
    <a href="register.php" class="d-block mt-3 text-center">Hesabın yok mu? Kayıt ol</a>
  </form>
</div>
</body>
</html>
