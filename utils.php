<?php
// utils.php – Yleiset apufunktiot profiilin hallintaan

// Kirjautumistarkistus
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        die("ACCESS DENIED");
    }
}

// Näyttää onnistumis- ja virheilmoitukset istunnosta
function flashMessages() {
    if (isset($_SESSION['success'])) {
        echo '<p style="color: green;">' . htmlentities($_SESSION['success']) . "</p>\n";
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo '<p style="color: red;">' . htmlentities($_SESSION['error']) . "</p>\n";
        unset($_SESSION['error']);
    }
}

// Tarkistaa, että profiilin pakolliset kentät on täytetty oikein
function validateProfile() {
    if (strlen($_POST['first_name']) < 1 || strlen($_POST['last_name']) < 1 ||
        strlen($_POST['email']) < 1 || strlen($_POST['headline']) < 1 ||
        strlen($_POST['summary']) < 1) {
        return "All fields are required";
    }

    if (strpos($_POST['email'], '@') === false) {
        return "Email address must contain @";
    }

    return true;
}

// Tarkistaa että Position-kentät on täytetty ja vuodet ovat numeroita
function validatePositions() {
    for ($i = 1; $i <= 9; $i++) {
        if (!isset($_POST['year' . $i]) && !isset($_POST['desc' . $i])) continue;

        $year = $_POST['year' . $i];
        $desc = $_POST['desc' . $i];

        if (strlen($year) == 0 || strlen($desc) == 0) {
            return "All fields are required";
        }

        if (!is_numeric($year)) {
            return "Position year must be numeric";
        }
    }
    return true;
}

// Lisää kaikki lomakkeella annetut Position-rivit tietokantaan
function insertPositions($pdo, $profile_id) {
    $rank = 1;
    for ($i = 1; $i <= 9; $i++) {
        if (!isset($_POST['year' . $i]) || !isset($_POST['desc' . $i])) continue;

        $year = $_POST['year' . $i];
        $desc = $_POST['desc' . $i];

        $stmt = $pdo->prepare('INSERT INTO Position (profile_id, rank, year, description)
                               VALUES (:pid, :rank, :year, :desc)');
        $stmt->execute([
            ':pid' => $profile_id,
            ':rank' => $rank,
            ':year' => $year,
            ':desc' => $desc
        ]);
        $rank++;
    }
}

// Hakee profiilin Position-rivit tietokannasta järjestyksessä
function loadPositions($pdo, $profile_id) {
    $stmt = $pdo->prepare('SELECT * FROM Position WHERE profile_id = :pid ORDER BY rank');
    $stmt->execute([':pid' => $profile_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Tarkistaa että Education-kentät on täytetty ja vuodet ovat numeroita
function validateEducations() {
    for ($i = 1; $i <= 9; $i++) {
        if (!isset($_POST['edu_year' . $i]) && !isset($_POST['edu_school' . $i])) continue;

        $year = $_POST['edu_year' . $i];
        $school = $_POST['edu_school' . $i];

        if (strlen($year) == 0 || strlen($school) == 0) {
            return "All fields are required";
        }

        if (!is_numeric($year)) {
            return "Education year must be numeric";
        }
    }
    return true;
}

// Lisää kaikki lomakkeella annetut Education-rivit tietokantaan
function insertEducations($pdo, $profile_id) {
    $rank = 1;
    for ($i = 1; $i <= 9; $i++) {
        if (!isset($_POST['edu_year' . $i]) || !isset($_POST['edu_school' . $i])) continue;

        $year = $_POST['edu_year' . $i];
        $school = $_POST['edu_school' . $i];

        // Tarkista löytyykö koulu jo Institution-taulusta
        $institution_id = false;
        $stmt = $pdo->prepare('SELECT institution_id FROM Institution WHERE name = :name');
        $stmt->execute([':name' => $school]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row !== false) {
            $institution_id = $row['institution_id'];
        } else {
            // Lisää uusi koulu Institution-tauluun
            $stmt = $pdo->prepare('INSERT INTO Institution (name) VALUES (:name)');
            $stmt->execute([':name' => $school]);
            $institution_id = $pdo->lastInsertId();
        }

        // Lisää Education-rivi
        $stmt = $pdo->prepare('INSERT INTO Education (profile_id, institution_id, rank, year)
                               VALUES (:pid, :iid, :rank, :year)');
        $stmt->execute([
            ':pid' => $profile_id,
            ':iid' => $institution_id,
            ':rank' => $rank,
            ':year' => $year
        ]);
        $rank++;
    }
}

// Hakee profiilin Education-rivit ja koulun nimet
function loadEducations($pdo, $profile_id) {
    $stmt = $pdo->prepare('
        SELECT year, name
        FROM Education JOIN Institution
        ON Education.institution_id = Institution.institution_id
        WHERE profile_id = :pid
        ORDER BY rank
    ');
    $stmt->execute([':pid' => $profile_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Hakee yhden profiilin tiedot ID:n perusteella (view.php)
function loadProfile($pdo, $profile_id) {
    $stmt = $pdo->prepare("SELECT * FROM Profile WHERE profile_id = :pid");
    $stmt->execute([':pid' => $profile_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
