    <style>
        body{
        }
        .container{
            display: flex;
            flex-direction: row;
            width: 80%;
            gap: 20px;
            align-items: center;
            padding: 50px;
        }
        .container button{
            margin-top: 15px;
            padding: 10px;
            background-color: whitesmoke;
            transition: 0.2s;
        }
        .container button:hover{
            background-color: white;
            border-radius: 5px 5px 5px 5px;
        }
        .container h2{
            width: 100%;
            max-width: 220px;
            text-align: right;
        }
        .container a{
            padding: 10px;
            background-color: #456944ff;
            border: 2px solid black;
            text-decoration: none;
            font-weight: bold;
            letter-spacing: 2px;
            color: white;
            transition: 0.2s;
        }
        .container a:hover{
            padding: 12px;
            background-color:#456960ff;
        }
    </style>
    <?php 
    include("yhteys.php");
    $sql_lause =  "SELECT * FROM opettajat";
    try {
    $kysely = $yhteys->prepare($sql_lause);
    $kysely->execute();
    } 
    catch (PDOException $e) {
                die("VIRHE: " . $e->getMessage());
        }
    $tulos = $kysely->fetchAll();
    ?> 
    <div class="container">
    <h2>Opettajat:</h2> <br><br>
    <?php
    foreach($tulos as $opettaja) {
        echo '<form method="POST" action="listaaopettajatiedot.php" style="display:inline">'
        . '<input type="hidden" name="opettaja_id" value="' . (int)$opettaja['tunnusnumero'] . '">'
        . '<button type="submit" id="opettaja-' . (int)$opettaja['tunnusnumero'] . '">'
        . htmlspecialchars($opettaja['opettajan_etunimi']) . ' '
        . htmlspecialchars($opettaja['opettajan_sukunimi'])
        . '</button>'
        . '</form><br><br>';
    }
    ?>
    <a href="lisaaopettaja.html">Lisää</a>
    <br><br>
    <a href="poistaopettaja.html">Poista</a>
    <br><br><br>
</div>

    <?php 
    include("yhteys.php");
    $sql_lause =  "SELECT * FROM opiskelijat";
    try {
    $kysely = $yhteys->prepare($sql_lause);
    $kysely->execute();
    } 
    catch (PDOException $e) {
                die("VIRHE: " . $e->getMessage());
        }
    $tulos = $kysely->fetchAll();
    ?>  
    <div class="container">
    <h2>Opiskelijat:</h2> <br><br>
    <?php
    foreach($tulos as $opiskelijat) {
        echo '<form method="POST" action="listaaopiskelijatiedot.php" style="display:inline">'
        . '<input type="hidden" name="opiskelija_id" value="' . (int)$opiskelijat['opiskelijanumero'] . '">'
        . '<button type="submit" id="opiskelija-' . (int)$opiskelijat['opiskelijanumero'] . '">'
        . htmlspecialchars($opiskelijat['Opiskelijan_etunimi']) . ' '
        . htmlspecialchars($opiskelijat['Opiskelijan_sukunimi']) . ' -//- '
        . htmlspecialchars($opiskelijat['Vuosikurssi']) . '. vuosikurssi'
        . '</button>'
        . '</form><br><br>';
    }
    ?>
    <a href="lisaaopiskelija.html">Lisää</a>
    <br><br>
    <a href="poistaopiskelija.html">Poista</a>
    <br><br><br>
</div>


    <?php 
    include("yhteys.php");
    $sql_lause =  "SELECT * FROM tilat";
    try {
    $kysely = $yhteys->prepare($sql_lause);
    $kysely->execute();
    } 
    catch (PDOException $e) {
                die("VIRHE: " . $e->getMessage());
        }
    $tulos = $kysely->fetchAll();
    ?>  
    <div class="container">
    <h2>Tilat:</h2> <br><br>
    <?php
    foreach($tulos as $tilat) {
        echo '<form method="POST" action="listaatilatiedot.php" style="display:inline">'
        . '<input type="hidden" name="tila_id" value="' . (int)$tilat['Tunnus'] . '">'
        . '<button type="submit" id="tila-' . (int)$tilat['Tunnus'] . '">'
        . htmlspecialchars($tilat['nimi']) . ' -//- Kapasiteetti: '
        . htmlspecialchars($tilat['kapasiteetti'])
        . '</button>'
        . '</form><br><br>';
    }
    ?>
    </div>

    <?php 
    include("yhteys.php");
    $sql_lause =  "SELECT * FROM kurssit";
    try {
    $kysely = $yhteys->prepare($sql_lause);
    $kysely->execute();
    } 
    catch (PDOException $e) {
                die("VIRHE: " . $e->getMessage());
        }
    $tulos = $kysely->fetchAll();
    ?>  
    <div class="container">
    <h2>Kurssit: </h2><br><br>
    <?php
    foreach($tulos as $kurssit) {
        echo '<form method="POST" action="listaakurssitiedot.php" style="display:inline">'
        . '<input type="hidden" name="kurssi_id" value="' . (int)$kurssit['Tunnus'] . '">'
        . '<button type="submit" id="kurssi-' . (int)$kurssit['Tunnus'] . '">'
        . htmlspecialchars($kurssit['Nimi']) 
        . '</button>'
        . '</form><br><br>';
    }
    ?>
    <a href="lisaakurssi.html">Lisää</a>
    <br><br>
    <a href="poistakurssi.html">Poista</a>
    <br><br><br>
</div>

    <?php 
    include("yhteys.php");
    $sql_lause =  "SELECT * FROM kurssikirjautumiset";
    try {
    $kysely = $yhteys->prepare($sql_lause);
    $kysely->execute();
    } 
    catch (PDOException $e) {
                die("VIRHE: " . $e->getMessage());
        }
    $tulos = $kysely->fetchAll();
    ?> 
    <div class="container"> 
    <h2>Kurssikirjautumiset: </h2><br><br>
    <?php
    foreach($tulos as $kurssikirjautumiset) {
        echo '<form method="POST" action="listaakurssikirjautumiset.php" style="display:inline">'
        . '<input type="hidden" name="kirjautumistunnus" value="' . (int)$kurssikirjautumiset['opiskelija_id'] . '">'
        . '<button type="submit" id="kurssikirjautumiset-' . (int)$kurssikirjautumiset['kirjautumistunnus'] . '">'
        . htmlspecialchars($kurssikirjautumiset['kirjautumistunnus']) 
        . '</button>'
        . '</form><br><br>';
    }
    ?>
    <a href="lisaakurssikirjautuminen.html">Lisää</a>
    <br><br>
    <a href="poistakurssikirjautuminen.html">Poista</a>
    <br><br><br>
</div>
