<?php
$input_angka = $_POST['input_angka'];
if ($input_angka % 2 == 0) {
    echo "Bilangan $input_angka ini genap";
} else {
    echo "Bilangan $input_angka ini ganjil";
}

    
?>