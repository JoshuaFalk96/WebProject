<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="utf-8">
<title>Profil - Burgen in Europa</title>
</head>
<body>

    <?php
    include ("header.php") 
    ?>
    
    <?php
        include("nav.php")
     ?> 
<hr>
    

    <main> 
        <h3>Kontaktinformationen von Vorname Nachname</h3>
        <img height="100" width="100" src="unknown.png" alt="Kein Bild gesetzt">
        <button type="button">Bild bearbeiten</button> 
        <p>Hier stehen alle Kontaktinformationen:</p>
        <p>Vorname: Joe <button type="button">Vorname Bearbeiten</button></p>
        <p>Nachname: Doe<button type="button">Nachname Bearbeiten</button></p>
        <button type="button">Passwort verändern</button>
        <p>altes Passwort</p>
        <input type="password">
        <p>neues Passwort</p>
        <input type="password">
        <p>neues Passwort bestätigen</p>
        <input type="password"><br>
        <button type="button">Passwort bestätigen</button>
        <p>Beschreibung:</p>
        <textarea cols="35" rows="5">Wenn man Bearbeiten drückt so werden die Kontaktdaten verändert</textarea><br>
        <button type="button">Bearbeiten/Speichern</button>
    </main>
   
 <?php
        include("footer.php")
  ?>

</body>
</html> 