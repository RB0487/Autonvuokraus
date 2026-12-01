<?php

$palvelin = "localhost";

$kayttaja = "root";

$salasana = "";

$tietokanta = "autonvuokraus";

$yhteys = mysqli_connect($palvelin, $kayttaja, $salasana, $tietokanta);

// Tarkistetaan tietokantayhteys
if (!$yhteys) {
    die("Tietokantayhteys epäonnistui: " . mysqli_connect_error());
}

// Asetetaan merkistö
mysqli_set_charset($yhteys, "utf8mb4");

// Asetetaan aikavyöhyke
date_default_timezone_set('Europe/Helsinki');

?>
 
<!-- index.php -->
<!DOCTYPE html>
<html lang="fi">
<head>
    <title>Autonvuokraus</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Autonvuokraus</h1>
    <ul>
        <li><a href="katsele_autoja.php">Katsele autoja</a></li>
        <li> <a href="katsele_asiakkaita.php">Katsele asiakkaita</a> </li>
<<<<<<< HEAD
        <li> <a href="katsele_vuokrauksia.php">Katsele vuokrauksia</a> </li>
=======
>>>>>>> refs/remotes/origin/main
        <!-- TEE: linkit muille sivuille, kun ne on tehty -->
    </ul>
</body>
</html>
