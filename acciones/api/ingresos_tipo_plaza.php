<?php
include "../../config/config.php";

$sql = "SELECT tipo_plaza, SUM(total_pago_reserva) AS total
        FROM tbl_reservas
        GROUP BY tipo_plaza";

$res = $con->query($sql);

$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
