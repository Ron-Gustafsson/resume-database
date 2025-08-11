<?php
session_start();          // Aloitetaan sessio
session_destroy();        // Tyhjennetään koko istunto

header('Location: login.php'); // Ohjataan takaisin aloitussivulle
exit();                  // Lopetetaan suoritus varmuuden vuoksi
?>