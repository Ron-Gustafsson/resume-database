<?php
session_start();

require_once "pdo.php";           // Tietokantayhteys
require_once "assets_links.php";  // Tyylit ja skriptit
require_once "utils.php";         // Apufunktiot (mm. requireLogin)

requireLogin(); // Varmistaa, että käyttäjä on kirjautunut sisään

// Jos käyttäjä painaa "Cancel" → palataan etusivulle
if (isset($_POST['cancel'])) {
    header("Location: index.php");
    return;
}

// Jos käyttäjä vahvistaa poiston (painaa "Delete")
if (isset($_POST['delete']) && isset($_POST['profile_id'])) {
    $pid = $_POST['profile_id'];          // Profiilin ID
    $uid = $_SESSION['user_id'];          // Kirjautuneen käyttäjän ID

    // Poistetaan ensin liittyvät Position-rivit
    $stmt = $pdo->prepare("DELETE FROM Position WHERE profile_id = :pid");
    $stmt->execute([':pid' => $pid]);

    // Poistetaan liittyvät Education-rivit
    $stmt = $pdo->prepare("DELETE FROM Education WHERE profile_id = :pid");
    $stmt->execute([':pid' => $pid]);

    // Poistetaan itse Profile (varmistetaan, että se kuuluu käyttäjälle)
    $stmt = $pdo->prepare("DELETE FROM Profile WHERE profile_id = :pid AND user_id = :uid");
    $stmt->execute([':pid' => $pid, ':uid' => $uid]);

    // Näytetään onnistumisviesti ja ohjataan etusivulle
    $_SESSION['success'] = "Profile deleted";
    header("Location: index.php");
    return;
}

// Jos `profile_id` puuttuu URL-osoitteesta → virheilmoitus
if (!isset($_GET['profile_id'])) {
    $_SESSION['error'] = "Missing profile_id";
    header("Location: index.php");
    return;
}

// Tarkistetaan, että profiili löytyy ja se kuuluu kirjautuneelle käyttäjälle
$pid = $_GET['profile_id'];
$uid = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT first_name, last_name FROM Profile 
                       WHERE profile_id = :pid AND user_id = :uid");
$stmt->execute([':pid' => $pid, ':uid' => $uid]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

// Jos profiilia ei löydy → virheilmoitus
if (!$row) {
    $_SESSION['error'] = "Could not load profile";
    header("Location: index.php");
    return;
}

$profile_id = $pid; // Tarvitaan HTML-lomakkeessa
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ron Gustafsson - Delete Profile</title>
</head>
<body>
<div class="container py-4">
    <h1 class="text-danger mb-4">Delete Profile</h1>

    <p>Are you sure you want to delete the profile:
        <strong><?= htmlentities($row['first_name']) ?> <?= htmlentities($row['last_name']) ?></strong>?
    </p>

    <form method="post" class="mt-4">
        <input type="hidden" name="profile_id" value="<?= htmlentities($profile_id) ?>">
        <div class="d-flex gap-2">
            <button type="submit" name="delete" class="btn btn-danger">Delete</button>
            <button type="submit" name="cancel" class="btn btn-secondary">Cancel</button>
        </div>
    </form>
</div>
</body>
</html>