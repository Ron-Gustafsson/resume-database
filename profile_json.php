<?php
// Tämä tiedosto palauttaa profiilin, positions ja educations -datan JSON-muodossa annetun profile_id:n perusteella. Testaa tiedostorakenteestasi riippuen esim -> http://localhost/res-database/profile_json.php?profile_id=17 (lopun numero sinun id).

// Käynnistetään sessio ja tuodaan tarvittavat tiedostot
session_start();
require_once "pdo.php";
require_once "utils.php";

// Tarkistetaan profile_id
$profile_id = $_GET['profile_id'] ?? false;
if (!$profile_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing profile_id']);
    return;
}

// Ladataan profiilin tiedot
$profile = loadProfile($pdo, $profile_id);
if (!$profile) {
    http_response_code(404);
    echo json_encode(['error' => 'Profile not found']);
    return;
}

// Ladataan positions ja educations
$positions = loadPositions($pdo, $profile_id);
$educations = loadEducations($pdo, $profile_id);

// Palautetaan JSON-muotoisena
header('Content-Type: application/json');
echo json_encode([
    'profile' => $profile,
    'positions' => $positions,
    'schools' => $educations
], JSON_PRETTY_PRINT);
