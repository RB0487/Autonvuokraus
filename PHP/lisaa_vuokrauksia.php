<?php
require_once('db.php');

$virhe = '';
$viesti = '';

$asiakasid = 0;
$autoid = 0;
$aloituspvm = '';
$lopetuspvm = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $asiakasid = (int)$_POST['asiakasid'];
    $autoid = (int)$_POST['autoid'];
    $aloituspvm = trim($_POST['aloituspvm']);
    $lopetuspvm = trim($_POST['lopetuspvm']);

    if ($asiakasid == 0 || $autoid == 0 || $aloituspvm == '' || $lopetuspvm == '') {
        $virhe = "Valitse asiakas ja auto sekä anna molemmat päivämäärät.";
    }

    if ($virhe == '') {
        // 1) Lisätään uusi vuokraus sopimus-tauluun
        $sql = "INSERT INTO sopimus
                (asiakasid, autoid, aloituspvm, lopetuspvm)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($yhteys, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iiss",
            $asiakasid,
            $autoid,
            $aloituspvm,
            $lopetuspvm
        );

        if (mysqli_stmt_execute($stmt)) {

            // 2) Merkitään auto ei-vapaaksi
            $sql2 = "UPDATE auto SET onkovapaa = 0 WHERE id = ?";
            $stmt2 = mysqli_prepare($yhteys, $sql2);

            mysqli_stmt_bind_param($stmt2, "i", $autoid);
            mysqli_stmt_execute($stmt2);

            mysqli_stmt_close($stmt2);

            $viesti = "Vuokraus lisättiin.";

            // Tyhjennetään lomake
            $asiakasid = 0;
            $autoid = 0;
            $aloituspvm = '';
            $lopetuspvm = '';

        } else {
            $virhe = "Vuokrauksen tallennus epäonnistui.";
        }

        mysqli_stmt_close($stmt);
    }
}

// Haetaan asiakkaat
$asiakkaat = mysqli_query(
    $yhteys,
    "SELECT id, etunimi, sukunimi FROM asiakas"
);

// Haetaan vain vapaat autot
$autot = mysqli_query(
    $yhteys,
    "SELECT id, valmistaja, malli FROM auto WHERE onkovapaa = 1"
);
?>

<!-- HTML-osa -->

<?php if ($virhe != '') { ?>
    <p class="viesti virhe">
        <?= htmlspecialchars($virhe) ?>
    </p>
<?php } ?>

<?php if ($viesti != '') { ?>
    <p class="viesti">
        <?= htmlspecialchars($viesti) ?>
    </p>
<?php } ?>

<form method="post">

    <p>
        <label>Asiakas:</label>
        <select name="asiakasid">
            <option value="0">-- Valitse --</option>

            <?php while ($rivi = mysqli_fetch_assoc($asiakkaat)) { ?>
                <option value="<?= (int)$rivi['id'] ?>"
                    <?= $asiakasid == $rivi['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($rivi['etunimi'] . " " . $rivi['sukunimi']) ?>
                </option>
            <?php } ?>

        </select>
    </p>

    <p>
        <label>Auto:</label>
        <select name="autoid">
            <option value="0">-- Valitse --</option>

            <?php while ($rivi = mysqli_fetch_assoc($autot)) { ?>
                <option value="<?= (int)$rivi['id'] ?>"
                    <?= $autoid == $rivi['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($rivi['valmistaja'] . " " . $rivi['malli']) ?>
                </option>
            <?php } ?>

        </select>
    </p>

    <p>
        <label>Alkaa:</label>
        <input type="date" name="aloituspvm"
               value="<?= htmlspecialchars($aloituspvm) ?>">
    </p>

    <p>
        <label>Päättyy:</label>
        <input type="date" name="lopetuspvm"
               value="<?= htmlspecialchars($lopetuspvm) ?>">
    </p>

    <input type="submit" value="Lisää vuokraus">

</form>
<p><a href="katsele_vuokrauksia.php">Takaisin</a></p> 