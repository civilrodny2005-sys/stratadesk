<?php
// dashboard.php
session_start();
require_once __DIR__ . '/config/db.php';

// Pwoteksyon: si moun nan pa konekte, li pa ka wè tablodbò a
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId   = (int) $_SESSION['user_id'];
$userName = $_SESSION['user_name'] ?? 'Itilizatè';
$userRole = $_SESSION['user_role'] ?? 'member';

$error   = '';
$success = '';

$allowedStatuses = ['draft', 'in_progress', 'completed'];

// Tretman fòm pou ajoute yon nouvo dosye (CREATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $category    = trim($_POST['category'] ?? 'Général');
    $status      = $_POST['status'] ?? 'draft';
    $description = trim($_POST['description'] ?? '');

    if ($title === '') {
        $error = 'Tit dosye a obligatwa.';
    } elseif ($category === '') {
        $category = 'Général';
    } elseif (!in_array($status, $allowedStatuses, true)) {
        $error = 'Estati sa a pa valid.';
    } else {
        $insert = $pdo->prepare(
            'INSERT INTO records (user_id, title, category, description, status)
             VALUES (:user_id, :title, :category, :description, :status)'
        );
        $insert->execute([
            'user_id'     => $userId,
            'title'       => $title,
            'category'    => $category,
            'description' => $description,
            'status'      => $status,
        ]);

        $success = 'Dosye a anrejistre avèk siksè!';
    }
}

// Rechèch ak filtè estati (via GET)
$search       = trim($_GET['search'] ?? '');
$filterStatus = $_GET['status'] ?? '';

$sql    = 'SELECT id, title, category, description, status, created_at
           FROM records
           WHERE user_id = :user_id';
$params = ['user_id' => $userId];

if ($search !== '') {
    $likeValue = '%' . $search . '%';
    $sql .= ' AND (title LIKE :search_title OR category LIKE :search_category OR description LIKE :search_description)';
    $params['search_title']       = $likeValue;
    $params['search_category']    = $likeValue;
    $params['search_description'] = $likeValue;
}

if (in_array($filterStatus, $allowedStatuses, true)) {
    $sql .= ' AND status = :status';
    $params['status'] = $filterStatus;
}

$sql .= ' ORDER BY created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ht">
<head>
    <meta charset="UTF-8">
    <title>Tablodbò - StrataDesk</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>StrataDesk — Tablodbò</h1>
            <p>
                Byenvini, <strong><?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?></strong>
                (Wòl: <?= htmlspecialchars($userRole, ENT_QUOTES, 'UTF-8') ?>) |
                <?php if ($userRole === 'admin'): ?>
                    <a href="admin_users.php">Jesyon Manm</a> |
                <?php endif; ?>
                <a href="logout.php">Dekonekte</a>
            </p>
        </header>

        <h2>Nouvo dosye</h2>

        <?php if ($error !== ''): ?>
            <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
            <div class="alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div>
                <label for="title">Tit dosye a</label>
                <input type="text" id="title" name="title" required>
            </div>
            <div>
                <label for="category">Kategori</label>
                <input type="text" id="category" name="category" value="Général">
            </div>
            <div>
                <label for="status">Estati</label>
                <select id="status" name="status">
                    <option value="draft">Brouyon (draft)</option>
                    <option value="in_progress">An kou (in_progress)</option>
                    <option value="completed">Fini (completed)</option>
                </select>
            </div>
            <div>
                <label for="description">Deskripsyon / Nòt</label>
                <textarea id="description" name="description" rows="4" cols="40"></textarea>
            </div>
            <button type="submit">Anrejistre dosye a</button>
        </form>

        <h2>Rechèch ak filtè</h2>
        <form method="GET" action="dashboard.php">
            <div>
                <label for="search">Mo kle (tit, kategori, deskripsyon)</label>
                <input type="text" id="search" name="search"
                       value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="Egzanp: pwojè, rapò...">
            </div>
            <div>
                <label for="filter_status">Filtre pa estati</label>
                <select id="filter_status" name="status">
                    <option value="">Tout estati</option>
                    <option value="draft" <?= $filterStatus === 'draft' ? 'selected' : '' ?>>Brouyon (draft)</option>
                    <option value="in_progress" <?= $filterStatus === 'in_progress' ? 'selected' : '' ?>>An kou (in_progress)</option>
                    <option value="completed" <?= $filterStatus === 'completed' ? 'selected' : '' ?>>Fini (completed)</option>
                </select>
            </div>
            <button type="submit">Filtre</button>
            <a href="dashboard.php" style="margin-left: 10px;">Reyinisyalize</a>
        </form>

        <h2>Dosye mwen yo (<?= count($records) ?>)</h2>

        <?php if (empty($records)): ?>
            <p>Pa gen okenn dosye ki koresponn ak rechèch oswa filtè sa a.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Tit</th>
                        <th>Kategori</th>
                        <th>Estati</th>
                        <th>Deskripsyon</th>
                        <th>Dat</th>
                        <th>Aksyon</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $record): ?>
                        <tr>
                            <td><?= htmlspecialchars($record['title'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($record['category'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($record['status'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= nl2br(htmlspecialchars($record['description'] ?? '', ENT_QUOTES, 'UTF-8')) ?></td>
                            <td><?= htmlspecialchars($record['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="actions">
                                <a href="edit.php?id=<?= (int) $record['id'] ?>">Modifye</a>
                                <form method="POST" action="delete.php"
                                      onsubmit="return confirm('Èske ou sèten ou vle efase dosye sa a?');">
                                    <input type="hidden" name="id" value="<?= (int) $record['id'] ?>">
                                    <button type="submit">Efase</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>