<?php
session_start();
require_once "pdo.php";
require_once "assets_links.php";

// Jos käyttäjä on jo kirjautunut, ohjataan indexiin
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Lomakkeen lähetys
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Tarkistetaan että kentät on täytetty
    if (empty($_POST['email']) || empty($_POST['pass']) || empty($_POST['name'])) {
        $_SESSION['error'] = "All fields are required";
        header("Location: register.php");
        exit();
    }

    // Tarkistetaan sähköpostin muoto
    if (strpos($_POST['email'], '@') === false) {
        $_SESSION['error'] = "Invalid email format";
        header("Location: register.php");
        exit();
    }

    // Tarkistetaan ettei email ole jo käytössä
    $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = :em");
    $stmt->execute([':em' => $_POST['email']]);
    if ($stmt->fetch()) {
        $_SESSION['error'] = "Email already registered";
        header("Location: register.php");
        exit();
    }

    // Tallennetaan uusi käyttäjä salasanan kanssa
    $hash = password_hash($_POST['pass'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (:nm, :em, :pw)");
    $stmt->execute([
        ':nm' => $_POST['name'],
        ':em' => $_POST['email'],
        ':pw' => $hash
    ]);

    $_SESSION['success'] = "Registration successful. Please log in.";
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
<div class="login-container">
    <h1 class="login-title">Make an account</h1>

    <?php
    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger">'.htmlentities($_SESSION['error']).'</div>';
        unset($_SESSION['error']);
    }
    ?>

    <form method="POST" class="login-form">
        <div class="mb-3">
            <label for="name">Name</label>
            <input class="form-control" type="text" name="name" id="name" placeholder="Your name">
        </div>

        <div class="mb-3">
            <label for="email">Email</label>
            <input class="form-control" type="text" name="email" id="email" placeholder="Your email">
        </div>

        <!-- Password-kenttä + Näyttönappi -->
        <div class="mb-3">
            <label for="pass" class="form-label">Password:</label>
            <div class="input-group">
                <input type="password" class="form-control" id="pass" name="pass" placeholder="Create a password">
                <button class="btn btn-outline-secondary toggle-password-btn" type="button" id="togglePassword" tabindex="-1">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-success register-button">Register</button>
    </form>

    <p class="register-link">Already have an account? <a href="login.php">Log in</a></p>
</div>

<!-- Scripti salasanan näkyvyys napille -->
<script>
document.getElementById('togglePassword').addEventListener('click', function () {
    const passwordInput = document.getElementById('pass');
    const icon = this.querySelector('i');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
});
</script>

</body>
</html>
