<?php
session_start();

require_once "pdo.php";
require_once "assets_links.php";
require_once "utils.php";

// Kirjautumistarkistus
requireLogin();

// -------------------- Cancel-napin käsittely --------------------
if (isset($_POST['cancel'])) {
    header("Location: index.php");
    return;
}

// -------------------- Lomakkeen lähetys --------------------
if (
    isset($_POST['first_name']) && isset($_POST['last_name']) &&
    isset($_POST['email']) && isset($_POST['headline']) &&
    isset($_POST['summary']) && isset($_POST['profile_id'])
) {
    // Validoinnit
    $val = validateProfile();
    if ($val !== true) {
        $_SESSION['error'] = $val;
        header("Location: edit.php?profile_id=" . $_POST['profile_id']);
        return;
    }

    $val = validatePositions();
    if ($val !== true) {
        $_SESSION['error'] = $val;
        header("Location: edit.php?profile_id=" . $_POST['profile_id']);
        return;
    }

    $val = validateEducations();
    if ($val !== true) {
        $_SESSION['error'] = $val;
        header("Location: edit.php?profile_id=" . $_POST['profile_id']);
        return;
    }

    // Päivitetään profiili
    $stmt = $pdo->prepare("UPDATE Profile SET first_name = :fn, last_name = :ln,
        email = :em, headline = :he, summary = :su
        WHERE profile_id = :pid AND user_id = :uid");
    $stmt->execute([
        ':fn' => $_POST['first_name'],
        ':ln' => $_POST['last_name'],
        ':em' => $_POST['email'],
        ':he' => $_POST['headline'],
        ':su' => $_POST['summary'],
        ':pid' => $_POST['profile_id'],
        ':uid' => $_SESSION['user_id']
    ]);

    // Poistetaan vanhat rivit ja lisätään uudet
    $stmt = $pdo->prepare("DELETE FROM Position WHERE profile_id = :pid");
    $stmt->execute([':pid' => $_POST['profile_id']]);
    insertPositions($pdo, $_POST['profile_id']);

    $stmt = $pdo->prepare("DELETE FROM Education WHERE profile_id = :pid");
    $stmt->execute([':pid' => $_POST['profile_id']]);
    insertEducations($pdo, $_POST['profile_id']);

    $_SESSION['success'] = "Profile updated";
    header("Location: index.php");
    return;
}

// -------------------- Profiilin, positionien ja educationien haku --------------------
$profile_id = $_GET['profile_id'] ?? false;
if ($profile_id === false) {
    $_SESSION['error'] = "Missing profile_id";
    header("Location: index.php");
    return;
}

$stmt = $pdo->prepare("SELECT * FROM Profile WHERE profile_id = :pid AND user_id = :uid");
$stmt->execute([
    ':pid' => $profile_id,
    ':uid' => $_SESSION['user_id']
]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);
if ($profile === false) {
    $_SESSION['error'] = "Bad value for profile_id";
    header("Location: index.php");
    return;
}

$positions = loadPositions($pdo, $profile_id);
$educations = loadEducations($pdo, $profile_id);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ron Gustafsson - Edit Profile</title>
    <?php require_once "assets_links.php"; ?>
</head>
<body>
<div class="container py-4">
    <h1 class="text-center mb-4">Editing Profile for <?= htmlentities($_SESSION['name']) ?></h1>

    <?php flashMessages(); ?>

    <form method="post">
        <input type="hidden" name="profile_id" value="<?= $profile_id ?>">

        <div class="mb-3">
            <label class="form-label">First Name:</label>
            <input type="text" name="first_name" class="form-control"
                   value="<?= htmlentities($profile['first_name']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Last Name:</label>
            <input type="text" name="last_name" class="form-control"
                   value="<?= htmlentities($profile['last_name']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="text" name="email" class="form-control"
                   value="<?= htmlentities($profile['email']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Headline:</label>
            <input type="text" name="headline" class="form-control"
                   value="<?= htmlentities($profile['headline']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Summary:</label>
            <textarea name="summary" rows="6" class="form-control"><?= htmlentities($profile['summary']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Positions:</label>
            <button type="button" id="addPos" class="btn btn-sm btn-success ms-2 mb-2">+ Add Position</button>
            <div id="position_fields">
                <?php
                $pos = 0;
                foreach ($positions as $position) {
                    $pos++;
                    echo '<div id="position'.$pos.'" class="mb-3">
                        <label>Year:</label>
                        <input type="text" name="year'.$pos.'" class="form-control mb-1"
                               value="'.htmlentities($position['year']).'" />
                        <label>Description:</label>
                        <textarea name="desc'.$pos.'" rows="3" class="form-control mb-1"
                                  placeholder="Enter job description">'.htmlentities($position['description']).'</textarea>
                        <input type="hidden" name="rank'.$pos.'" value="'.$pos.'">
                        <button class="btn btn-sm btn-danger" onclick="$(\'#position'.$pos.'\').remove(); return false;">Remove</button>
                    </div>';
                }
                ?>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Education:</label>
            <button type="button" id="addEdu" class="btn btn-sm btn-success ms-2 mb-2">+ Add Education</button>
            <div id="edu_fields">
                <?php
                $edu = 0;
                foreach ($educations as $education) {
                    $edu++;
                    echo '<div id="edu'.$edu.'" class="mb-3">
                        <label>Year:</label>
                        <input type="text" name="edu_year'.$edu.'" class="form-control mb-1"
                               value="'.htmlentities($education['year']).'" />
                        <label>School:</label>
                        <input type="text" name="edu_school'.$edu.'" class="form-control school mb-1"
                               value="'.htmlentities($education['name']).'" />
                        <input type="hidden" name="edu_rank'.$edu.'" value="'.$edu.'">
                        <button class="btn btn-sm btn-danger" onclick="$(\'#edu'.$edu.'\').remove(); return false;">Remove</button>
                    </div>';
                }
                ?>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Save</button>
            <button type="submit" name="cancel" class="btn btn-secondary">Cancel</button>
        </div>
    </form>
</div>

<!-- Dynaaminen lisäys JavaScriptillä -->
<script>
let countPos = <?= $pos ?>;
let countEdu = <?= $edu ?>;

$(document).ready(function () {
    $('#addPos').click(function (event) {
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

    // jQuery UI autocomplete (halutessasi voit ottaa käyttöön)
    // $(document).on('focus', '.school', function(){
    //     if (!$(this).data("uiAutocomplete")) {
    //         $(this).autocomplete({ source: "school.php" });
    //     }
    // });
});
</script>
</body>
</html>