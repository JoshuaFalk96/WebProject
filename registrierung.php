<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Registrierung - Burgen in Europa</title>
</head>
<body>
     <?php
        include("Header.php")
     ?>
     <?php
        include("nav.php")
     ?>
     
     <form>
        <fieldset>
         <legend>Registrierung</legend>
         <p>Vorname angeben:</p>
         <input type="text">
         <p>Nachname angeben:</p>
         <input type="text">
         <p>E-Mail Adresse angeben</p>
         <input type="text">
         <p>Passwort angeben:</p>
         <input type="password">
         <p>Passwort bestätigen:</p>
         <input type="password"><br><br>
         <button>Registrieren</button>
         </fieldset>
     </form>
     
     <?php
        include("footer.php")
     ?>
</body>
</html>