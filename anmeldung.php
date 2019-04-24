<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Anmelden - Burgen in Europa</title>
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
         <legend>Anmeldung</legend>
         <p>E-Mail Adresse:</p>
         <input type="text">
         <p>Passwort:</p>
         <input type="password"><br><br>
         <button>Anmelden</button>
         </fieldset>
     </form>
     
     <?php
        include("footer.php")
     ?>
</body>
</html>