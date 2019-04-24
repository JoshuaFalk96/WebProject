<!doctype html>
<html lang="de">

<head>
    <meta charset="utf-8">
    <title>Schloss Neuschwanstein</title>
</head>

<body>
    <?php
        include("header.php")
    ?>
    <hr>
    <?php
        include("nav.php")
    ?>
    <hr>
    <h2>Schloss Neuschwanstein</h2>
    <img src="neuschwanstein.jpg" alt="Neuschwanstein" height="400" width="600">
    <p>
        <strong>Standort:</strong>
        Bayern, Deutschland
        <br>
        <strong>Bauzeitpunkt:</strong>
        um 1869
        <br>
        <strong>Baustil:</strong>
        Burgenromantik
        <br>
        <strong>öffentlich zugänglich:</strong>
        ja
        <br>
    </p>
    <p>Das Schloss Neuschwanstein steht oberhalb von Hohenschwangau bei Füssen im südöstlichen bayerischen Allgäu. Der Bau wurde ab 1869 für den bayerischen König Ludwig II. als idealisierte Vorstellung einer Ritterburg aus der Zeit des Mittelalters errichtet. Die Entwürfe stammen von Christian Jank, die Ausführung übernahmen Eduard Riedel und Georg von Dollmann. Der König lebte nur wenige Monate im Schloss, er starb noch vor der Fertigstellung der Anlage. Neuschwanstein wurde ursprünglich als Neue Burg Hohenschwangau bezeichnet, seinen heutigen Namen trägt es seit 1886. Eigentümer des Schlosses ist der Freistaat Bayern; es wird von der Bayerischen Verwaltung der staatlichen Schlösser, Gärten und Seen betreut und bewirtschaftet. </p>
    <p>Author: Christian, zuletzt bearbeitet am: heute</p>
    <a href="http://www.neuschwanstein.de" target="_blank">Zur offiziellen Website</a>
    <!-- Platzhalter für SocialMedia -->
    <div id="socialmedia">

    </div>
    <br>
    <hr>

    <!-- Kommentare -->
    <div id="comments" class="entryComments">
        <h3>Kommentare</h3>
        <p>Noch keine Kommentare vorhanden.</p>
    </div>

    <!-- Kommentar verfassen -->
    <div id="respond" class="commentRespond">
        <h3 id="replyTitle" class="commentReplyTitle">Artikel kommentieren</h3>
        <form id="form" class="commentForm">
            <p class="commentFormComment">
                <label for="comment">Kommentar</label>
                <br>
                <textarea id="comment" name="comment" cols="40" rows="8" required="required" maxlength="1000"></textarea>
            </p>
            <p class="commentFormAuthor">
                <label for="author">Name</label>
                <br>
                <input type="text" name="author" required="required" maxlength="30">
            </p>
            <p class="formSubmit">
                <input type="submit" value="Kommentar senden">
            </p>
        </form>
    </div>
    <?php
        include("footer.php")
    ?>
</body>

</html>
