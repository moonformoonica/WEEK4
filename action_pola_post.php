<?php
echo "Pola yang terbentuk <br>";
$input_angka = $_POST['input_angka'];
for ($i = 1; $i <= $input_angka ; $i++) {
    if ($input_angka == $i or $i == 1) {
        echo "$i";}
    else { echo'*';
    }
}

echo "<br>";
for ($i = 1; $i <= $input_angka ; $i++) {
    if ($input_angka == $i or $i == 1) {
        echo "*";
    } else {
        echo "$i";
    }
}
?>