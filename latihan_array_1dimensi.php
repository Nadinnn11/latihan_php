
<?php

$buah = ["Apel", "Jeruk", "Mangga", "Pisang", "Anggur"];
echo "Daftar Buah :<br>";
echo "<ol>";
for($i = 0; $i < count($buah); $i++){
    echo "<li>" . $buah[$i] . "</li>";
}
echo "<ol>";
?>
