<?php
include('koneksi.php');

// Data motor yang akan ditambahkan
$data_motor = array(
    array("Honda", "Beat", 2022, 15000000, 5),
    array("Honda", "Vario", 2023, 18000000, 3),
    array("Yamaha", "NMAX", 2023, 25000000, 2),
    array("Yamaha", "Aerox", 2022, 22000000, 4),
    array("Suzuki", "Nex", 2021, 12000000, 6),
    array("Kawasaki", "Ninja", 2023, 35000000, 1),
    array("Honda", "PCX", 2023, 28000000, 2),
    array("Yamaha", "XMAX", 2023, 45000000, 1)
);

foreach ($data_motor as $motor) {
    $merk = $motor[0];
    $tipe = $motor[1];
    $tahun = $motor[2];
    $harga = $motor[3];
    $stok = $motor[4];
    
    $sql = "INSERT INTO motor (merk, tipe, tahun, harga, stok) 
            VALUES ('$merk', '$tipe', '$tahun', '$harga', '$stok')";
    
    if (mysqli_query($conn, $sql)) {
        echo "Berhasil menambah: $merk $tipe <br>";
    } else {
        echo "Gagal menambah: $merk $tipe - " . mysqli_error($conn) . "<br>";
    }
}

echo "<h3>Data motor berhasil ditambahkan!</h3>";
echo "<a href='inputdata.php'>Kembali ke Input Data</a>";
?>