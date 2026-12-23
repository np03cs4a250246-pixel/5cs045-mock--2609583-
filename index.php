<?php
require __DIR__ . '/connect.php';

$stmt = $pdo->query('SELECT petID, petName, species FROM exam_pets ORDER BY petID DESC');
$exam_pets = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Catalogue</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="top-bar">
            <h1>Pet Catalogue</h1>
            <a href="add.php" class="btn btn-primary">+ Add New Pet</a>
        </header>

        <?php if (empty($exam_pets)): ?>
            <p class="empty-msg">No records found.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>petID</th>
                        <th>petName</th>
                        <th>species</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($exam_pets as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) $row['petID'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $row['petName'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="badge"><?= htmlspecialchars((string) $row['species'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="actions">
                                <a href="edit.php?petID=<?= htmlspecialchars((string) $row['petID'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-edit">Edit</a>
                                <a href="delete.php?petID=<?= htmlspecialchars((string) $row['petID'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-delete">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>