<?php
include "../../config/config.php";

$sql = "SELECT estado_reserva, COUNT(*) AS cantidad
        FROM tbl_reservas
        GROUP BY estado_reserva";

$res = mysqli_query($con, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($res)) {
    $data[] = $row;
}

echo json_encode($data);
?>
