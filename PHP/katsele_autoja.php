<?php

require_once('db.php');

// Haetaan kaikki autot tietokannasta
$sql = "SELECT * FROM auto";

$tulos = mysqli_query($yhteys, $sql);

?>

<!DOCTYPE html>
<html lang="fi">

<head>
    <title>Katsele autoja</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <h1>Autot</h1>

    <p><a href="../index.php">Takaisin etusivulle</a></p>

    <table>

        <tr>
            <th>Kuva</th>
            <th>Rekisterinumero</th>
            <th>Valmistaja</th>
            <th>Malli</th>
            <th>Hinta</th>
            <th>Vapaana</th>
        </tr>

        <?php while ($rivi = mysqli_fetch_assoc($tulos)) { ?>

        <tr>

            <td>
                <img src="../images/<?= htmlspecialchars($rivi['malli']) ?>.png" width="100">
            </td>

            <td><?= htmlspecialchars($rivi['rekno']) ?></td>

            <td><?= htmlspecialchars($rivi['valmistaja']) ?></td>

            <td><?= htmlspecialchars($rivi['malli']) ?></td>

            <td><?= htmlspecialchars($rivi['hinta']) ?> €</td>

            <td><?= $rivi['onkovapaa'] ? 'Kyllä' : 'Ei' ?></td>

        </tr>

        <?php } ?>

    </table>

</body>

</html>