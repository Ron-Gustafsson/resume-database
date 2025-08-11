<?php
session_start();
require_once "pdo.php";
require_once "assets_links.php";

// Jos käyttäjä on jo kirjautunut, ohjataan index-sivulle
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

// Kun lomake lähetetään
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Tarkista että kentät on täytetty
    if (empty($_POST['email']) || empty($_POST['pass'])) {
        $_SESSION['error'] = "Email and password are required";
        header("Location: login.php");
        exit();
    }

    // Varmista että sähköposti sisältää @-merkin
    if (strpos($_POST['email'], '@') === false) {
        $_SESSION['error'] = "Email must contain @";
        header("Location: login.php");
        exit();
    }

    // Haetaan käyttäjä tietokannasta
    $stmt = $pdo->prepare("SELECT user_id, name, password FROM users WHERE email = :em");
    $stmt->execute([':em' => $_POST['email']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($_POST['pass'], $user['password'])) {
        // Kirjautuminen onnistui
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['success'] = "Login successful!";
        header("Location: index.php");
        exit();
    } else {
        // Väärä tunnus tai salasana
        $_SESSION['error'] = "Incorrect email or password";
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
<div class="login-container">
    <h1 class="login-title">Please Log In</h1>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= htmlentities($_SESSION['error']) ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    
    <form method="POST" class="login-form">
        <div class="mb-3">
            <label for="email" class="form-label">Email address:</label>
            <input type="text" name="email" id="email" class="form-control" placeholder="Enter your email">
        </div>
        
        <!-- Password-kenttä + Näyttönappi -->
        <div class="mb-3">
            <label for="pass" class="form-label">Password:</label>
            <div class="input-group">
                <input type="password" class="form-control" id="pass" name="pass" placeholder="Enter your password">
                <button class="btn btn-outline-secondary toggle-password-btn" type="button" id="togglePassword" tabindex="-1">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <!-- Login  -->
        <div class="mb-3">
            <button type="submit" class="btn btn-primary login-button">Login</button>
        </div>
    </form>
    
    <!-- Tämä skripti mahdollistaa salasanakentän näyttämisen/piilottamisen silmäkuvakkeella -->
    <script>
    document.getElementById('togglePassword').addEventListener('click', function () {
        const field = document.getElementById('pass');
        const icon = this.querySelector('i');
        const type = field.type === 'password' ? 'text' : 'password';
        field.type = type;
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    });
    </script>

    <p class="register-link">Don't have an account? <a href="register.php">Register here</a></p>
</div>
</body>
</html>