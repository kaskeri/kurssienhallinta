<?php
include("yhteys.php");

$vanhaetunimi = $_POST['opiskelijan_vanhaetunimi'];
$annettuetunimi    = $_POST['opiskelijan_uusietunimi'];
$annettusukunimi   = $_POST['opiskelijan_uusisukunimi'];
$annettuvuosikurssi      = $_POST['opiskelijan_uusivuosikurssi'];


if (!empty($annettuetunimi)){
    $sql = "UPDATE opiskelijat
            SET Opiskelijan_etunimi = :etunimi
            WHERE Opiskelijan_etunimi = :vanhaetunimi";

    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
        ':etunimi'  => $annettuetunimi,
        ':vanhaetunimi' => $vanhaetunimi
    ]);
    $vanhaetunimi = $annettuetunimi;
} 

if (!empty($annettusukunimi)){
    $sql = "UPDATE opiskelijat
            SET Opiskelijan_sukunimi = :sukunimi
            WHERE Opiskelijan_etunimi = :vanhaetunimi";

    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
        ':sukunimi'  => $annettusukunimi,
        ':vanhaetunimi' => $vanhaetunimi
    ]);
}

if (!empty($annettuvuosikurssi)){
    $sql = "UPDATE opiskelijat
            SET Vuosikurssi = :vuosikurssi
            WHERE Opiskelijan_etunimi = :vanhaetunimi";

    $kysely = $yhteys->prepare($sql);
    $kysely->execute([
        ':vuosikurssi'  => $annettuvuosikurssi,
        ':vanhaetunimi' => $vanhaetunimi
    ]);
}

echo "Käyttäjä $annettuetunimi $annettusukunimi muokattu!";
?>
<a href="listaa2.php">Takaisin</a>

