<?php
// edit.php
session_start();
require_once __DIR__ . '/config/db.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$id     = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: dashboard.php');
    exit;
}

// Chèche dosye a epi verifye ke li fè pati itilizatè ki konekte a
$stmt = $pdo->prepare(
    'SELECT id, user_id, title, category, description, status
     FROM records
     WHERE id = :id AND user_id = :user_id
     LIMIT 1'
);
$stmt->execute([
    'id'      => $id,
    'user_id' => $userId,
]);
$record = $stmt->fetch();

if (!$record) {
    // Dosye a pa egziste oswa li pa fè pati itilizatè sa a
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $category    = trim($_POST['category'] ?? 'Général');
    $status      = $_POST['status'] ?? 'draft';
    $description = trim($_POST['description'] ?? '');

    $allowedStatuses = ['draft', 'in_progress', 'completed'];

    if ($title === '') {
        $error = 'Tit dosye a obligatwa.';
    } elseif ($category === '') {
        $category = 'Général';
    } elseif (!in_array($status, $allowedStatuses, true)) {
        $error = 'Estati sa a pa valid.';
    } else {
        $update = $pdo->prepare(
            'UPDATE records
             SET title = :title, category = :category, description = :description, status = :status
             WHERE id = :id AND user_id = :user_id'
        );
        $update->execute([
            'title'       => $title,
            'category'    => $category,
            'description' => $description,
            'status'      => $status,
            'id'          => $id,
            'user_id'     => $userId,
        ]);

        header('Location: dashboard.php');
        exit;
    }

    // Mete valè yo ajou nan varyab $record si gen erè pou chan yo pa pèdi sa itilizatè a tape
    $record['title']       = $title;
    $record['category']    = $category;
    $record['description'] = $description;
    $record['status']      = $status;
}
?>
<!DOCTYPE html>
<html lang="ht">
<head>
    <meta charset="UTF-8">
    <title>Modifye dosye - StrataDesk</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container auth-box">
        <h1>Modifye dosye</h1>
        <p><a href="dashboard.php">← Retounen sou tablodbò a</a></p>

        <?php if ($error !== ''): ?>
            <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div>
                <label for="title">Tit dosye a</label>
                <input type="text" id="title" name="title"
                       value="<?= htmlspecialchars($record['title'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div>
                <label for="category">Kategori</label>
                <input type="text" id="category" name="category"
                       value="<?= htmlspecialchars($record['category'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div>
                <label for="status">Estati</label>
                <select id="status" name="status">
                    <option value="draft" <?= $record['status'] === 'draft' ? 'selected' : '' ?>>Brouyon (draft)</option>
                    <option value="in_progress" <?= $record['status'] === 'in_progress' ? 'selected' : '' ?>>An kou (in_progress)</option>
                    <option value="completed" <?= $record['status'] === 'completed' ? 'selected' : '' ?>>Fini (completed)</option>
                </select>
            </div>
            <div>
                <label for="description">Deskripsyon / Nòt</label>
                <textarea id="description" name="description" rows="4" cols="40"><?= htmlspecialchars($record['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
            <button type="submit">Anrejistre modifikasyon an</button>
        </form>
    </div>
</body>
</html>