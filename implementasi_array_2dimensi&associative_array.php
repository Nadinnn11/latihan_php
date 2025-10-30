<?php
$nilai = [
    [
        "nama" => "Jaka", 
        "tugas" => 80, 
        "uts" => 75, 
        "uas" => 85
    ],
    [
        "nama" => "Sinta", 
        "tugas" => 90, 
        "uts" => 88, 
        "uas" => 92
    ],
    [
        "nama" => "Budi", 
        "tugas" => 70,
        "uts" => 65, 
        "uas" => 78
    ]
];

foreach($nilai as $mhs){
    echo "Nama: " . $mhs["nama"] . "<br>";
    echo "Nilai Tugas: " . $mhs["tugas"] . "<br>";
    echo "Nilai UTS: " . $mhs["uts"] . "<br>";
    echo "Nilai UAS: " . $mhs["uas"] . "<br>";
    echo "---------------------------<br>";
    
}
?>