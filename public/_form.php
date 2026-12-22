<?php /** @var array $contact @var array $errors @var string $buttonText */ ?>
<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endforeach; ?>

<form method="POST">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" value="<?= e($contact['name'] ?? '') ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="<?= e($contact['email'] ?? '') ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" value="<?= e($contact['phone'] ?? '') ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea name="address" rows="2" class="form-control"><?= e($contact['address'] ?? '') ?></textarea>
    </div>

    <button class="btn btn-primary"><?= e($buttonText) ?></button>
    <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
</form>
