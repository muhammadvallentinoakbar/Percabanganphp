<?php
$grade = "B";

switch ($grade) {
    case "A":
    case "B":
        $keterangan = "Sangat Memuaskan, Anda Lulus!";
        break;

    case "C":
        $keterangan = "Cukup Memuaskan, Anda Lulus dengan Syarat.";
        break;

    case "D":
    case "E":
        $keterangan = "Mohon Maaf, Anda Tidak Lulus.";
        break;

    default:
        $keterangan = "Grade Tidak Dikenali.";
}

echo "Keterangan Kelulusan: $keterangan.";
?>
