<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berlatih String PHP</title>
</head>
<body>

<h1>Berlatih String PHP</h1>

<h2>Soal No 1</h2>

<?php
// Soal No 1
$string1 = "Hello PHP!";
$string2 = "I'm ready for the challenges";

echo "Panjang String: " . strlen($string1) .
", jumlah kata:" . str_word_count($string1) .
" <b>Dari Kata Hello PHP!</b><br>";

echo "Panjang String: " . strlen($string2) .
", jumlah kata:" . str_word_count($string2) .
" <b>Dari Kata I'm ready for the challenges</b>";
?>

<br><br>

<h2>Soal No 2</h2>

<?php
// Soal No 2
$string = "I love PHP";
$kata = explode(" ", $string);

echo 'String: "' . $string . '"<br>';
echo "Kata pertama: " . $kata[0] . "<br>";
echo "Kata kedua: " . $kata[1] . "<br>";
echo "Kata Ketiga: " . $kata[2];
?>

<br><br>

<h2>Soal No 3</h2>

<?php
// Soal No 3
$string3 = "PHP is old but Good!";
$hasil = str_replace("Good!", "awesome", $string3);

echo 'String: "' . $string3 . '"<br>';
echo $hasil;
?>

</body>
</html>