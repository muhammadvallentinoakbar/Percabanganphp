<?php
$grade = "D";

$prioritas_bimbingan = ($grade == "D" || $grade == "E")
    ? "Wajib Bimbingan"
    : "Tidak Wajib Bimbingan";

echo "Status Bimbingan: $prioritas_bimbingan.";
?>
