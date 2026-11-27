<?php
// admin_users.php
session_start();
require_once __DIR__ . '/config/db.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (($_SESSION['user_role'] ?? 'member') !== 'admin') {
    header('Location: dashboard.php');
    exit;
}

$currentAdminId = (int) $_SESSION['user_id'];
$message = '';
$error   = '';

// Chanje estati yon manm (active <-> suspended)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetUserId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    $newStatus    = $_POST['status'] ?? '';

    if (!$targetUserId || !in_array($newStatus, ['active', 'suspended'], true)) {
        $error = 'Done aksyon an pa valid.';
    } elseif ($targetUserId === $currentAdminId) {
        $error = 'Ou pa ka sispann pwòp kont admin pa w la isit la.';
    } else {
        $update = $pdo->prepare('UPDATE users SET status = :status WHERE id = :id');
        $update->execute([
            'status' => $newStatus,
            'id'     => $targetUserId,
        ]);
        $message = 'Estati itilizatè a mete ajou avèk siksè!';
    }
}

// Chèche tout itilizatè yo
$stmt = $pdo->query('SELECT id, full_name, email, role, status, created_at FROM users ORDER BY id ASC');
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ht">
<head>
    <meta charset="UTF-8">
    <title>Jesyon Manm (Admin) - StrataDesk</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>StrataDesk — Jesyon Manm</h1>
            <p>
                <a href="dashboard.php">← Retounen sou Tablodbò</a> |
                <a href="logout.php">Dekonekte</a>
            </p>
        </header>

        <?php if ($error !== ''): ?>
            <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if ($message !== ''): ?>
            <div class="alert-success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Non konplè</th>
                    <th>Imèl</th>
                    <th>Wòl</th>
                    <th>Estati</th>
                    <th>Enskri</th>
                    <th>Aksyon</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= (int) $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($u['role'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($u['status'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($u['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="actions">
                            <?php if ((int) $u['id'] === $currentAdminId): ?>
                                <em>Kont ou</em>
                            <?php else: ?>
                                <form method="POST" action="">
                                    <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                                    <?php if ($u['status'] === 'active'): ?>
                                        <input type="hidden" name="status" value="suspended">
                                        <button type="submit">Sispann</button>
                                    <?php else: ?>
                                        <input type="hidden" name="status" value="active">
                                        <button type="submit">Reaktive</button>
                                    <?php endif; ?>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>