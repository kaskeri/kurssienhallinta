<?php
include("yhteys.php");

$kirjautumistunnus = $_POST['kirjautumistunnus'] ?? null;

if ($kirjautumistunnus) {
    $sql = "
        SELECT 
            k.opiskelija_id, k.kurssi_id, k.kirjautumispaiva,
            o.Opiskelijan_etunimi AS Opiskelijan_etunimi,
            o.Opiskelijan_sukunimi AS Opiskelijan_sukunimi,
            c.Nimi AS KurssiNimi
        FROM opiskelijat o
        LEFT JOIN kurssikirjautumiset k ON k.opiskelija_id = o.Opiskelijanumero
        LEFT JOIN kurssit c ON k.kurssi_id = c.Tunnus
        WHERE o.Opiskelijanumero = :id
    ";

    $stmt = $yhteys->prepare($sql);
    $stmt->bindParam(':id', $kirjautumistunnus, PDO::PARAM_INT);
    $stmt->execute();
    $tulokset = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($tulokset) {
        echo "Opiskelijan nimi: " . htmlspecialchars($tulokset[0]['Opiskelijan_etunimi']) . " "
             . htmlspecialchars($tulokset[0]['Opiskelijan_sukunimi']) . "<br><br>";

        echo "Kurssit:<br>";
        foreach ($tulokset as $rivi) {
            if (!empty($rivi['kurssi_id'])) {
                echo "Kurssin nimi: " . htmlspecialchars($rivi['KurssiNimi']) . "<br>"
                   . "Kirjautumispäivä: " . htmlspecialchars($rivi['kirjautumispaiva']) . "<br><br>";
            }
        }
    } else {
        echo "Kirjautumisia ei löytynyt.";
    }
} else {
    echo "Kirjautumista ei valittu.";
}
?>
<a href="listaa2.php">Takaisin</a>
<br><br>
<a href="muokkaakurssikirjautuminen.html">Muokkaa</a>
