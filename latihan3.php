<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Penyisipan PHP pada HTML</title>
</head>
<body>
     Kapal Asing, Silahkan identifikasi diri anda! <br>
    <?php
    // Berikut ini adalah inisiasi beberapa variabel
    $namad = "Bejo";
    $namat = "Noto";
    $namab = "Negoro";
    ?>
    <b> Ini adalah kapal Federasi planet USS Enterprise. <br>
    <?php
        print("saya $namad,$namat,$namab, kapten kapal.</b>");
        print $namad.$namat.$namab;
    echo "<br>";
    echo "saya", $namad,$namat,$namab;
    ?>
</body>
</html>