<?php include("db.php"); ?>
<?php
if (isset($_SESSION["user_id"])) { header("Location: index.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $passwordPlain = $_POST["password"] ?? "";

    if (strlen($username) < 3 || strlen($passwordPlain) < 4) {
        $error = "Kullanıcı adı veya şifre çok kısa.";
    } else {
        $password = password_hash($passwordPlain, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        if ($stmt === false) { $error = "Sorgu hazırlanamadı."; }
        else {
            $stmt->bind_param("ss", $username, $password);
            if ($stmt->execute()) {
                header("Location: login.php?registered=1");
                exit();
            } else {
                if ($conn->errno == 1062) {
                    $error = "Bu kullanıcı adı zaten alınmış.";
                } else {
                    $error = "Kayıt başarısız! (" . $conn->error . ")";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kayıt Ol</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container p-4" style="max-width:480px;">
  <h3 class="mb-3">Kayıt Ol</h3>
  <?php if(isset($_GET["registered"])): ?>
    <div class="alert alert-success">Kayıt başarılı! Giriş yapabilirsin.</div>
  <?php endif; ?>
  <?php if(isset($error)) echo "<div class='alert alert-danger'>".htmlspecialchars($error)."</div>"; ?>
  <form method="POST" class="card card-body shadow-sm">
    <label class="form-label">Kullanıcı Adı</label>
    <input type="text" name="username" class="form-control mb-3" required>
    <label class="form-label">Şifre</label>
    <input type="password" name="password" class="form-control mb-3" required>
    <button class="btn btn-primary w-100">Kaydol</button>
    <a href="login.php" class="d-block mt-3 text-center">Zaten hesabın var mı? Giriş yap</a>
  </form>
</div>
</body>
</html>
