<?php
session_start();
require_once "assets_links.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile Viewer</title>

    <!-- Handlebars -->
    <script src="https://cdn.jsdelivr.net/npm/handlebars@latest/dist/handlebars.min.js"></script>
</head>
<body>
<div class="container login-container"> <!-- käytetään samaa ulkoasua kuin muissa lomakkeissa -->
    <h1 class="login-title">Profile Information:</h1>

    <!-- Profiilin tiedot tähän -->
    <div id="profile-display"></div>

    <!-- Takaisin etusivulle ja JSON-dataan -->
    <a href="index.php" class="btn btn-primary mt-4">Done</a>
    <button id="json-button" class="btn btn-secondary mt-4 ms-2">Show JSON</button>

    <!-- Scripti JSON-datan hakemiseen jos profile_id on olemassa -->
    <script>
        // Haetaan profile_id URL-parametreista
        const profileId = new URLSearchParams(window.location.search).get('profile_id');

        // Aktivoidaan JSON-nappi vain jos profile_id on olemassa
        document.getElementById('json-button').addEventListener('click', function () {
            if (profileId) {
                // Avataan JSON-näkymä uuteen välilehteen
                window.open('profile_json.php?profile_id=' + encodeURIComponent(profileId), '_blank');
            } else {
                alert('Missing profile_id');
            }
        });
    </script>
</div>

<!-- Handlebars-malli -->
<script id="profile-template" type="text/x-handlebars-template">
    <p><strong>First Name:</strong> {{profile.first_name}}</p>
    <p><strong>Last Name:</strong> {{profile.last_name}}</p>
    <p><strong>Email:</strong> {{profile.email}}</p>
    <p><strong>Headline:</strong> {{profile.headline}}</p>
    <p><strong>Summary:</strong></p>
    <div class="summary-text">{{profile.summary}}</div>
    <br>

    <p><strong>Position:</strong></p>
    {{#if positions.length}}
        <ul>
        {{#each positions}}
            <li>{{year}}: {{description}}</li>
        {{/each}}
        </ul>
    {{else}}
        <p>No positions found.</p>
    {{/if}}

    <p><strong>Education:</strong></p>
    {{#if schools.length}}
        <ul>
        {{#each schools}}
            <li>{{year}}: {{name}}</li>
        {{/each}}
        </ul>
    {{else}}
        <p>No education entries found.</p>
    {{/if}}
</script>

<!-- JavaScript: AJAX + Handlebars -->
<script>
// Hae profile_id URL-parametrina
const urlParams = new URLSearchParams(window.location.search);
const profile_id = urlParams.get('profile_id');

if (!profile_id) {
    document.getElementById('profile-display').innerHTML = '<div class="alert alert-danger">Missing profile_id</div>';
} else {
    fetch('profile_json.php?profile_id=' + encodeURIComponent(profile_id))
        .then(response => {
            if (!response.ok) throw new Error("Profile not found");
            return response.json();
        })
        .then(data => {
            const source = document.getElementById('profile-template').innerHTML;
            const template = Handlebars.compile(source);
            const html = template(data);
            document.getElementById('profile-display').innerHTML = html;
        })
        .catch(error => {
            document.getElementById('profile-display').innerHTML = '<div class="alert alert-danger">' + error.message + '</div>';
        });
}
</script>
</body>
</html>
