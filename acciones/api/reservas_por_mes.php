<?php
include "../../config/config.php";

$sql = "SELECT DATE_FORMAT(fecha_entrega, '%Y-%m') AS mes,
               COUNT(*) AS total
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
