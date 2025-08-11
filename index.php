<?php
session_start();

require_once "pdo.php";
require_once "assets_links.php";
require_once "utils.php";

// Varmistetaan, että käyttäjä on kirjautunut sisään
requireLogin();

// Haetaan profiilit kirjautuneelle käyttäjälle
$stmt = $pdo->prepare("
    SELECT profile_id, first_name, last_name, headline 
    FROM Profile WHERE user_id = :uid
");
$stmt->execute([':uid' => $_SESSION['user_id']]);
$profiles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ron Gustafsson - Resume Database</title>
    <?php require_once "assets_links.php"; ?>
</head>
<body>
<div class="container py-4">
    <h1 class="text-center mb-4">Welcome to the Resume Database</h1>
    <p class="text-center">Logged in as <strong><?= htmlentities($_SESSION['name']) ?></strong></p>

    <?php flashMessages(); ?>

    <?php if (empty($profiles)): ?>
        <div class="alert alert-info mt-4">No profiles found</div>
    <?php else: ?>
        <div class="table-responsive mt-4">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Headline</th>
                        <th style="width: 150px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($profiles as $profile): ?>
                        <tr>
                            <td>
                                <a href="view.php?profile_id=<?= $profile['profile_id'] ?>">
                                    <?= htmlentities($profile['first_name'] . ' ' . $profile['last_name']) ?>
                                </a>
                            </td>
                            <td><?= htmlentities($profile['headline']) ?></td>
                            <td>
                                <a href="edit.php?profile_id=<?= $profile['profile_id'] ?>" class="btn btn-primary">Edit</a>
                                <a href="delete.php?profile_id=<?= $profile['profile_id'] ?>" class="btn btn-danger">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="mt-4 d-flex justify-content-between">
        <a href="add.php" class="btn btn-primary">Add New Entry</a>
        <a href="logout.php" class="btn btn-outline-secondary" onclick="return confirm('Haluatko varmasti kirjautua ulos?')">Logout</a>
    </div>
</div>
</body>
</html>