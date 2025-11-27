<?php
include("yhteys.php");

$opiskelija_id = $_POST['opiskelija_id'] ?? null;

if ($opiskelija_id) {
    $sql = "
        SELECT o.Opiskelijan_etunimi, o.Opiskelijan_sukunimi, o.Vuosikurssi,
             c.Nimi AS KurssiNimi, c.Alkupäivä
        FROM opiskelijat o
        LEFT JOIN kurssikirjautumiset k ON k.Opiskelija_id = o.Opiskelijanumero
        LEFT JOIN kurssit c ON k.kurssi_id = c.Tunnus
        WHERE o.Opiskelijanumero = :id
    ";

    $stmt = $yhteys->prepare($sql);
    $stmt->bindParam(':id', $opiskelija_id, PDO::PARAM_INT);
    $stmt->execute();
    $tulokset = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($tulokset) {
        echo "Opiskelijan nimi: " . htmlspecialchars($tulokset[0]['Opiskelijan_etunimi']) . " "
             . htmlspecialchars($tulokset[0]['Opiskelijan_sukunimi']) . "<br>";
        echo "Vuosikurssi: " . htmlspecialchars($tulokset[0]['Vuosikurssi']) . "<br><br>";

        echo "Kurssit:<br>";
        foreach ($tulokset as $rivi) {
            if ($rivi['KurssiNimi']) {
                echo "Kurssin nimi: " . htmlspecialchars($rivi['KurssiNimi']) . "<br>"
                   . "  Alkamispäivä: " . htmlspecialchars($rivi['Alkupäivä']) . "<br><br>";
            }
        }
    } else {
        echo "Opiskelijaa ei löytynyt.";
    }
} else {
    echo "Opiskelijaa ei valittu.";
}
?>
<a href="listaa2.php">Takaisin</a>
<br><br>
<a href="muokkaaopiskelija.html">Muokkaa</a>