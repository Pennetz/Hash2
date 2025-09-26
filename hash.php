<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <pre>
        <?php
            $testo1 = file_get_contents("./testo1.txt");
            $testo2 = file_get_contents("./testo2.txt");
            //echo $testo;

            $hash1 = hash("sha256", $testo1);
            $hash2 = hash("sha256", $testo2);

            echo "<h1>primo hash</h1><br>";
            var_dump($hash1);
            echo "<hr><h1>secondo hash</h1><br>";
            var_dump($hash2);
        ?>
    </pre>

</body>
</html>