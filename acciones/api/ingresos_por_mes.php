<?php
include "../../config/config.php";

$sql = "SELECT DATE_FORMAT(fecha_pago_factura, '%Y-%m') AS mes,
               SUM(total_pago_reserva) AS ingresos
        FROM tbl_reservas
        GROUP BY mes
        ORDER BY mes ASC";

$res = $con->query($sql);

$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
