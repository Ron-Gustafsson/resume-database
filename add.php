<?php
// Käynnistetään sessio
session_start();

// Ladataan tarvittavat tiedostot
require_once "pdo.php";
require_once "utils.php"; // Omat apufunktiot (validointi, tallennus)

// Kirjautumis tarkistus
requireLogin();

// Käsitellään lomakkeen lähetys
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Jos käyttäjä painoi "Cancel", ohjataan takaisin etusivulle
    if (isset($_POST['cancel'])) {
        header('Location: index.php');
        return;
    }

    // Tarkistetaan profiilin kenttien oikeellisuus
    $val = validateProfile();
    if ($val !== true) {
        $_SESSION['error'] = $val;
        header("Location: add.php");
        return;
    }

    // Tarkistetaan positioiden validointi
    $val = validatePositions();
    if ($val !== true) {
        $_SESSION['error'] = $val;
        header("Location: add.php");
        return;
    }

    // Tarkistetaan koulutustietojen validointi
    $val = validateEducations();
    if ($val !== true) {
        $_SESSION['error'] = $val;
        header("Location: add.php");
        return;
    }

    // Tallennetaan profiili tietokantaan
    $stmt = $pdo->prepare("INSERT INTO Profile 
        (user_id, first_name, last_name, email, headline, summary) 
        VALUES (:uid, :fn, :ln, :em, :hl, :su)");
    $stmt->execute([
        ':uid' => $_SESSION['user_id'],
        ':fn'  => $_POST['first_name'],
        ':ln'  => $_POST['last_name'],
        ':em'  => $_POST['email'],
        ':hl'  => $_POST['headline'],
        ':su'  => $_POST['summary']
    ]);

    // Haetaan lisätyn profiilin ID
    $profile_id = $pdo->lastInsertId();

    // Tallennetaan position- ja education-tiedot utils-funktioiden avulla
    insertPositions($pdo, $profile_id);
    insertEducations($pdo, $profile_id);

    $_SESSION['success'] = "Profile added";
    header("Location: index.php");
    return;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ron Gustafsson - Add New Profile</title>
    <?php require_once "assets_links.php"; ?>

    <!-- JS-validointi ennen lomakkeen lähetystä -->
    <script>
    function validateForm(event) {
        const clickedButton = event.submitter;
        if (clickedButton && clickedButton.name === "cancel") {
            return true;
        }

        const first = document.getElementById("first_name").value.trim();
        const last = document.getElementById("last_name").value.trim();
        const email = document.getElementById("email").value.trim();
        const headline = document.getElementById("headline").value.trim();
        const summary = document.getElementById("summary").value.trim();

        if (!first || !last || !email || !headline || !summary) {
            alert("All fields are required");
            return false;
        }

        if (!email.includes('@')) {
            alert("Email address must contain @");
            return false;
        }

        return true;
    }
    </script>
</head>
<body>
    <div class="container py-4">
    <h1 class="text-center mb-4">Adding Profile for <?= htmlentities($_SESSION['name']) ?></h1>

    <!-- Flash-viestit -->
    <?php flashMessages(); ?>

    <!-- Lomake -->
    <form method="post" onsubmit="return validateForm(event);" class="add-profile-container">
        <h2 class="mb-4 text-center">Add New Profile</h2>

        <div class="mb-3">
            <label for="first_name" class="form-label">First Name:</label>
            <input type="text" name="first_name" id="first_name" class="form-control">
        </div>

        <div class="mb-3">
            <label for="last_name" class="form-label">Last Name:</label>
            <input type="text" name="last_name" id="last_name" class="form-control">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email:</label>
            <input type="text" name="email" id="email" class="form-control">
        </div>

        <div class="mb-3">
            <label for="headline" class="form-label">Headline:</label>
            <input type="text" name="headline" id="headline" class="form-control">
        </div>

        <div class="mb-3">
            <label for="summary" class="form-label">Summary:</label>
            <textarea name="summary" id="summary" rows="6" class="form-control"></textarea>
        </div>

        <!-- Dynaamiset positioalueet -->
        <div class="mb-3">
            <label class="form-label">Positions:</label>
            <button type="button" id="addPos" class="btn btn-sm btn-success ms-2">+ Add Position</button>
            <div id="position_fields" class="mt-3"></div>
        </div>

        <!-- Dynaamiset koulutusalueet -->
        <div class="mb-3">
            <label class="form-label">Education:</label>
            <button type="button" id="addEdu" class="btn btn-sm btn-success ms-2">+ Add Education</button>
            <div id="edu_fields" class="mt-3"></div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" name="add" class="btn btn-primary">Add Profile</button>
            <button type="submit" name="cancel" class="btn btn-secondary">Cancel</button>
        </div>
    </form>


    <!-- JS: Position & Education -kenttien dynaaminen lisääminen -->
    <script>
    let countPos = 0;
    let countEdu = 0;

    $(document).ready(function() {
        $('#addPos').click(function(event) {
            event.preventDefault();
            if (countPos >= 9) {
                alert("Maximum of nine position entries exceeded");
                return;
            }
            countPos++;
            $('#position_fields').append(
                `<div id="position${countPos}" class="mb-3">
                    <label>Year:</label>
                    <input type="text" name="year${countPos}" class="form-control mb-1" />
                    <label>Description:</label>
                    <textarea name="desc${countPos}" rows="3" class="form-control mb-1" placeholder="Enter your job title"></textarea>
                    <input type="hidden" name="rank${countPos}" value="${countPos}">
                    <button class="btn btn-sm btn-danger" onclick="$('#position${countPos}').remove(); return false;">Remove</button>
                </div>`
            );
        });

        $('#addEdu').click(function (event) {
            event.preventDefault();
            if (countEdu >= 9) {
                alert("Maximum of nine education entries exceeded");
                return;
            }
            countEdu++;
            $('#edu_fields').append(
                `<div id="edu${countEdu}" class="mb-3">
                    <label>Year:</label>
                    <input type="text" name="edu_year${countEdu}" class="form-control mb-1" />
                    <label>School:</label>
                    <input type="text" name="edu_school${countEdu}" class="form-control school mb-1" placeholder="Enter your institution" />
                    <input type="hidden" name="edu_rank${countEdu}" value="${countEdu}">
                    <button class="btn btn-sm btn-danger" onclick="$('#edu${countEdu}').remove(); return false;">Remove</button>
                </div>`
            );
        });

        // // jQuery UI autocomplete koulun nimiin
        // $(document).on('focus', '.school', function() {
        //     if (!$(this).data("uiAutocomplete")) {
        //         $(this).autocomplete({ source: "school.php" });
        //     }
        // });
    });
    </script>
    </div>
</body>
</html>