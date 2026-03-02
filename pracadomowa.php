<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <input type="submit" name="generuj" value="generuj">
    </form>

    <?php
    if (isset($_POST["generuj"])) {
        echo "<h1>OL</h1>";
        echo "<ol>";
        for ($o = 0; $o < 10; $o++) {
            $random = rand(1, 49);
            echo "<li>$random</li>";
        }
        echo "</ol>";

        echo "<h1>UL</h1>";
        echo "<ul>";
        for ($o = 0; $o < 10; $o++) {
            $random = rand(1, 49);
            echo "<li>$random</li>";
        }
        echo "</ul>";

        echo "<h1>Losowe Imie</h1>";
        $tablica = ["Andrzej", "Oliwier", "Oliwier2", "Marko", "Artur", "Filyp", "Vitalii", "Zosia", "Aleksander"];
        $rand = rand(0, 8);
        echo "Losowe imie: $tablica[$rand]";
    }
    ?>
</body>
</html>
