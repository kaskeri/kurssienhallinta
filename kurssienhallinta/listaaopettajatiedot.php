<?php
include("yhteys.php");

$opettaja_id = $_POST['opettaja_id'] ?? null;

if ($opettaja_id) {
    $sql = "
        SELECT o.opettajan_etunimi, o.opettajan_sukunimi, o.Aine,
       k.Nimi AS KurssiNimi, k.Kuvaus AS KurssiKuvaus, k.Alkupäivä, k.Loppupäivä,
       t.Nimi AS TilanNimi
FROM opettajat o
LEFT JOIN kurssit k ON k.Opettaja_id = o.tunnusnumero
LEFT JOIN tilat t ON k.tila_id = t.Tunnus
WHERE o.tunnusnumero = :id

    ";

    $stmt = $yhteys->prepare($sql);
    $stmt->bindParam(':id', $opettaja_id, PDO::PARAM_INT);
    $stmt->execute();
    $tulokset = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($tulokset) {
        echo "Opettajan nimi: " . htmlspecialchars($tulokset[0]['opettajan_etunimi']) . " " 
             . htmlspecialchars($tulokset[0]['opettajan_sukunimi']) . "<br>";
        echo "Aine: " . htmlspecialchars($tulokset[0]['Aine']) . "<br><br>";


        foreach ($tulokset as $rivi) {
            if ($rivi['KurssiNimi']) { 
                echo "Kurssin nimi: " . htmlspecialchars($rivi['KurssiNimi']) . "<br>"
                   . "Kurssin kuvaus: " . htmlspecialchars($rivi['KurssiKuvaus']) . "<br>"
                   . "Alkupäivä: " . htmlspecialchars($rivi['Alkupäivä']) . "<br>"
                   . "Loppupäivä: " . htmlspecialchars($rivi['Loppupäivä']) . "<br>"
                   . "Tila: " . htmlspecialchars($rivi['TilanNimi']) . "<br><br>";
            }
        }
    } else {
        echo "Opettajaa ei löytynyt.";
    }
} else {
    echo "Opettajaa ei valittu.";
}
?>
<a href="listaa2.php">Takaisin</a>
<br><br>
<a href="muokkaaopettaja.html">Muokkaa</a>
