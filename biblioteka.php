<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BIBLIOTEKA SZKOLNAq</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <head>
        <h2>STRONA BIBLIOTEKI SZKOLNEJ WIEDZAMIN</h2>
    </head>
    <section>
        <h3>Nasze dzisiejsze propozycje:</h3>
        <table>
            <tr>
                <th>Autor</th>
                <th>Tytuł</th>
                <th>Katalog</th>
            </tr>
            <?php
            $db=@mysqli_connect('localhost','root','','biblioteka');
            $zapytanie="SELECT autor,tytul,kod FROM `ksiazki` ORDER by RAND() LIMIT 5;";
            $wynik=mysqli_query($db,$zapytanie);
            while($wiersz=mysqli_fetch_array($wynik)){
                echo "<tr><td>".$wiersz['autor']."</td><td>".$wiersz['tytul']."</td><td>".$wiersz['kod']."</td></tr>";
            }
            mysqli_close($db);
            ?>
        </table>
    </section>
    <main>
        <article id="ar1">
            <img src="ksiazka1.png" alt="okładka książki">
            <p>Według różnych podań najpaskudniejsza ropucha nosi w głowie piękny, cenny klejnot.</p>
        </article>
        <article id="ar2">
        <img src="ksiazka2.png" alt="okładka książki">
        <p>Panna Stefcia i Maryla nie są to zbyt grzeczne damy, nawet nie słuchają mamy...</p>
        </article>
        <article id="ar3">
        <img src="ksiazka3.png" alt="okładka książki">
        <p>Ratuj mnie, przyjacielu, w ostatniej potrzebie: Kocham piękną Irenę. Rodzice i ona...</p>
        </article>
    </main>
    <footer>
        <p>Stronę wykonał: Viktoriia Karpenko</p>
    </footer>
</body>
</html>