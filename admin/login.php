<?php
session_start();
require_once '../config/db.php';

// Zaten giriş yapılmışsa direkt panele gönder
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Lütfen kullanıcı adı ve şifrenizi girin!';
    } else {
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        // Hash'lenmiş şifre kontrolü
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];

            header('Location: index.php');
            exit;
        } else {
            $error = 'Hatalı kullanıcı adı veya şifre!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Girişi | My Agency CMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex align-items-center min-vh-100">

    <div class="container" style="max-width: 400px;">
        <div class="card shadow-lg border-0 rounded-3 p-4">
            <h4 class="text-center fw-bold mb-4">CMS Admin Girişi</h4>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="login.php" method="POST" autocomplete="off">
    <div class="mb-3">
        <label for="username" class="form-label fw-bold">Kullanıcı Adı</label>
        <input type="text" name="username" id="username" class="form-control" placeholder="admin" required autocomplete="off">
    </div>

    <div class="mb-4">
        <label for="password" class="form-label fw-bold">Şifre</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required autocomplete="new-password">
    </div>

    <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Giriş Yap</button>
</form>
        </div>
    </div>

</body>
</html>