
<?php
require_once('db.php');

$sql = "SELECT s.id, s.aloituspvm, s.lopetuspvm, s.palautettu,
               a.etunimi, a.sukunimi,
               au.rekno, au.valmistaja, au.malli
        FROM sopimus s
        JOIN asiakas a ON s.asiakasid = a.id
        JOIN auto au ON s.autoid = au.id
        ORDER BY s.aloituspvm DESC";

$tulos = mysqli_query($yhteys, $sql);
?>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../css/style.css">
</head>
<table>
    <tr>
        <th>Asiakas</th>
        <th>Auto</th>
        <th>Rekisterinumero</th>
        <th>Aloituspäivä</th>
        <th>Lopetuspäivä</th>
        <th>Tila</th>
    </tr>

<?php while ($rivi = mysqli_fetch_assoc($tulos)) { ?>
    <tr>
        <td>
            <?= htmlspecialchars($rivi['etunimi'] . " " . $rivi['sukunimi']) ?>
        </td>

        <td>
            <?= htmlspecialchars($rivi['valmistaja'] . " " . $rivi['malli']) ?>
        </td>

        <td>
            <?= htmlspecialchars($rivi['rekno']) ?>
        </td>

        <td>
            <?= date('d.m.Y', strtotime($rivi['aloituspvm'])) ?>
        </td>

        <td>
            <?= date('d.m.Y', strtotime($rivi['lopetuspvm'])) ?>
        </td>

        <td>
            <?php if ($rivi['palautettu'] === null) { ?>
                Vuokrattu
            <?php } else { ?>
                Palautettu <?= date('d.m.Y', strtotime($rivi['palautettu'])) ?>
            <?php } ?>
        </td>
    </tr>
<?php } ?>
</table>
<p> <a href="lisaa_vuokrauksia.php"> lisää vuokrauksia</a> </p>