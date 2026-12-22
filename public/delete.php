<?php

require __DIR__ . '/../src/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

verifyCsrf();

$stmt = db()->prepare('DELETE FROM contacts WHERE id = :id');
$stmt->execute(['id' => (int) ($_POST['id'] ?? 0)]);

header('Location: index.php?success=' . urlencode('Contact deleted successfully.'));
exit;
