<?php
// register.php
require_once __DIR__ . '/config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || $email === '' || $password === '') {
        $error = 'Tanpri ranpli tout chan obligatwa yo.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Adrès imèl sa a pa valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Modpas la dwe gen omwen 6 karaktè.';
    } elseif ($password !== $confirm) {
        $error = 'De modpas yo pa menm.';
    } else {
        // Tcheke si imèl la egziste deja
        $check = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $check->execute(['email' => $email]);

        if ($check->fetch()) {
            $error = 'Gen yon lòt kont ki deja itilize imèl sa a.';
        } else {
            // Hash modpas la anvan nou sove l
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $insert = $pdo->prepare(
                'INSERT INTO users (full_name, email, password_hash) VALUES (:full_name, :email, :password_hash)'
            );
            $insert->execute([
                'full_name'     => $fullName,
                'email'         => $email,
                'password_hash' => $passwordHash,
            ]);

            $success = 'Kont ou kreye avèk siksè! Ou ka konekte kounye a.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ht">
<head>
    <meta charset="UTF-8">
    <title>Enskripsyon - StrataDesk</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
    <div class="glass-card">
        <h1>Enskripsyon</h1>

        <?php if ($error !== ''): ?>
            <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
            <div class="alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div>
                <label for="full_name">Non konplè</label>
                <input type="text" id="full_name" name="full_name" placeholder="Antre non konplè w" required>
            </div>
            <div>
                <label for="email">Imèl</label>
                <input type="email" id="email" name="email" placeholder="egzanp@imel.com" required>
            </div>
            <div>
                <label for="password">Modpas</label>
                <input type="password" id="password" name="password" placeholder="Omwen 6 karaktè" required>
            </div>
            <div>
                <label for="confirm_password">Konfime modpas la</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Repete modpas la" required>
            </div>
            <button type="submit">Enskri</button>
        </form>

        <p class="glass-footer">
            Ou deja gen yon kont? <a href="login.php">Konekte</a>
        </p>
    </div>
</body>
</html>