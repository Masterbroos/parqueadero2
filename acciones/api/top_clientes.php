<?php
include "../../config/config.php";

$sql = "SELECT c.nombre_completo AS cliente,
               COUNT(r.id) AS reservas,
               SUM(r.total_pago_reserva) AS total_pagado
        FROM tbl_reservas r
        INNER JOIN tbl_clientes c ON c.IdUser = r.id_cliente
        GROUP BY r.id_cliente
        ORDER BY reservas DESC
        LIMIT 5";

$res = $con->query($sql);

$data = [];
while ($row = $res->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>
