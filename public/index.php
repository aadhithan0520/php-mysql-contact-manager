<?php

require __DIR__ . '/../src/db.php';

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $stmt = db()->prepare(
        'SELECT * FROM contacts
         WHERE name LIKE :q_name OR email LIKE :q_email OR phone LIKE :q_phone
         ORDER BY id DESC'
    );
    $like = '%' . $search . '%';
    $stmt->execute(['q_name' => $like, 'q_email' => $like, 'q_phone' => $like]);
} else {
    $stmt = db()->query('SELECT * FROM contacts ORDER BY id DESC');
}

$contacts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Contact Manager</h3>
        <a href="create.php" class="btn btn-primary">+ Add Contact</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?= e($_GET['success']) ?></div>
    <?php endif; ?>

    <form method="GET" class="mb-3">
        <input type="text" name="search" value="<?= e($search) ?>"
               class="form-control" placeholder="Search by name, email or phone...">
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr><th>Name</th><th>Email</th><th>Phone</th><th>Address</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                <?php if (!$contacts): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No contacts found.</td></tr>
                <?php endif; ?>
                <?php foreach ($contacts as $contact): ?>
                    <tr>
                        <td><strong><?= e($contact['name']) ?></strong></td>
                        <td><?= e($contact['email']) ?></td>
                        <td><?= e($contact['phone']) ?></td>
                        <td><?= e($contact['address']) ?></td>
                        <td class="text-end">
                            <a href="edit.php?id=<?= (int) $contact['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="delete.php" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this contact?')">
                                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="id" value="<?= (int) $contact['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
