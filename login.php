<?php
// login.php
session_start();
require_once __DIR__ . '/config/db.php';

// Si itilizatè a deja konekte, nou voye l dirèkteman sou tablodbò a
if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Tanpri antre imèl ak modpas ou.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT id, full_name, email, password_hash, role, status FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $error = 'Imèl oswa modpas la pa korèk.';
        } elseif ($user['status'] !== 'active') {
            $error = 'Kont sa a sispann. Kontakte yon administratè.';
        } else {
            // Rejenerasyon ID sesyon an pou plis sekirite kont fixation de session
            session_regenerate_id(true);

            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];

            header('Location: dashboard.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ht">
<head>
    <meta charset="UTF-8">
    <title>Koneksyon - StrataDesk</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
    <div class="glass-card">
        <h1>Koneksyon</h1>

        <?php if ($error !== ''): ?>
            <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div>
                <label for="email">Adrès imèl</label>
                <input type="email" id="email" name="email" placeholder="Antre imèl ou" required>
            </div>
            <div>
                <label for="password">Modpas</label>
                <input type="password" id="password" name="password" placeholder="Antre modpas ou" required>
            </div>
            <button type="submit">Konekte</button>
        </form>

        <p class="glass-footer">
            Ou poko gen kont? <a href="register.php">Enskri</a>
        </p>
    </div>
</body>
</html>