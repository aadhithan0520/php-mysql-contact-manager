<?php

require __DIR__ . '/../src/db.php';

$contact = ['name' => '', 'email' => '', 'phone' => '', 'address' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();

    $contact = [
        'name' => trim($_POST['name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'address' => trim($_POST['address'] ?? ''),
    ];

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
                'INSERT INTO contacts (name, email, phone, address)
                 VALUES (:name, :email, :phone, :address)'
            );
            $stmt->execute($contact);
            header('Location: index.php?success=' . urlencode('Contact added successfully.'));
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
    <title>Add Contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 640px;">
    <div class="card shadow-sm"><div class="card-body">
        <h4 class="mb-3">Add Contact</h4>
        <?php $buttonText = 'Save Contact'; require __DIR__ . '/_form.php'; ?>
    </div></div>
</div>
</body>
</html>
