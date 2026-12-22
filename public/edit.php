<?php

require __DIR__ . '/../src/db.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM contacts WHERE id = :id');
$stmt->execute(['id' => $id]);
$contact = $stmt->fetch();

if (!$contact) {
    http_response_code(404);
    exit('Contact not found.');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $contact = array_merge($contact, [
        'name' => trim($_POST['name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'address' => trim($_POST['address'] ?? ''),
    ]);

    if ($contact['name'] === '') {
        $errors[] = 'Name is required.';
    }
    if (!filter_var($contact['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email is required.';
    }
    if ($contact['phone'] === '') {
        $errors[] = 'Phone is required.';
    }

    if (!$errors) {
        try {
            $stmt = db()->prepare(
                'UPDATE contacts
                 SET name = :name, email = :email, phone = :phone, address = :address
                 WHERE id = :id'
            );
            $stmt->execute([
                'name' => $contact['name'],
                'email' => $contact['email'],
                'phone' => $contact['phone'],
                'address' => $contact['address'],
                'id' => $id,
            ]);
            header('Location: index.php?success=' . urlencode('Contact updated successfully.'));
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Could not save. The email may already exist.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 640px;">
    <div class="card shadow-sm"><div class="card-body">
        <h4 class="mb-3">Edit Contact</h4>
        <?php $buttonText = 'Update Contact'; require __DIR__ . '/_form.php'; ?>
    </div></div>
</div>
</body>
</html>
