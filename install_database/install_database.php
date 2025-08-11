<?php
// Tietokantapalvelimen osoite (yleensä 'localhost' paikallisessa käytössä)
$host = 'localhost';

// Tietokannan nimi – voit muuttaa tätä esim. 'resume' tms.
$dbname = 'resume-database';

// MySQL-käyttäjätunnus – XAMPP-ympäristössä yleensä 'root'
$user = 'root';

// Salasana – XAMPP:ssa oletuksena tyhjä, joten tätä ei tarvitse muuttaa
$pass = '';

try {
    // Yhteys MySQL-palvelimeen ilman tietokantaa
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Luo tietokanta, jos sitä ei ole
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` 
                DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci");

    echo "✅ Tietokanta '$dbname' luotu tai oli jo olemassa.<br>";

    // Valitse tietokanta käyttöön
    $pdo->exec("USE `$dbname`");

    // Valitse oikea SQL-tiedosto: demodata vai tyhjä rakenne
    $file = isset($_GET['demo']) ? 'database_demo.sql' : 'database_empty.sql';

    // Tarkista että tiedosto on olemassa
    if (!file_exists(__DIR__ . DIRECTORY_SEPARATOR . $file)) {
        throw new Exception("SQL-tiedostoa ei löytynyt: $file");
    }

    // Lue SQL-tiedoston sisältö ja suorita se
    $sql = file_get_contents(__DIR__ . DIRECTORY_SEPARATOR . $file);
    $pdo->exec($sql);

    echo "✅ Tietokantarakenne asennettu onnistuneesti tiedostosta: $file";
} catch (PDOException $e) {
    echo "❌ PDO-virhe: " . $e->getMessage();
} catch (Exception $e) {
    echo "❌ Virhe: " . $e->getMessage();
}
?>
