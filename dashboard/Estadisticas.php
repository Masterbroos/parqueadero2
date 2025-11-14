<?php
session_start();
if (isset($_SESSION['emailUser']) != "" && $_SESSION['rol'] == 1) {
    $IdUser     = $_SESSION['IdUser'];
    $email      = $_SESSION['emailUser'];
    $rolUser    = $_SESSION['rol'];
?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <?php
        include('bases/head.html');
        include('bases/toastr.html');
        ?>
        <style>
            .charts-container {
                display: flex;
                flex-wrap: wrap;
                gap: 20px;
                justify-content: center;
            }

            .chart-box {
                flex: 1 1 calc(50% - 20px);
                max-width: calc(50% - 20px);
                background: #fff;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            .chart-box.full {
                flex: 1 1 100%;
                max-width: 100%;
            }

            .chart-box h2 {
                text-align: center;
                margin-bottom: 15px;
            }
        </style>
    </head>

    <body>
        <?php
        include('../msjs.php');
        include('bases/loader.html');
        ?>
        <div class="container-scroller">
            <?php include 'bases/navbar.php'; ?>
            <div class="container-fluid page-body-wrapper">
                <?php
                include 'bases/config.html';
                include 'bases/nav.php';
                include 'funciones.php';
                $mis_reservas = getAllReservasPorEstadoReserva($con, 2);
                ?>
                <div class="main-panel">
                    <div class="content-wrapper">
                        <div class="row justify-content-md-center">
                            <div class="col-lg-12 grid-margin stretch-card">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="charts-container">
                                            <div class="chart-box">
                                                <h2>Uso por tipo de plaza</h2><canvas id="graficoTipoPlaza"></canvas>
                                            </div>
                                            <div class="chart-box">
                                                <h2>Reservas por Estado</h2><canvas id="graficoEstadoReserva"></canvas>
                                            </div>
                                            <div class="chart-box">
                                                <h2>Ingresos por tipo de plaza</h2><canvas id="graficoIngresosTipo"></canvas>
                                            </div>
                                            <div class="chart-box">
                                                <h2>Reservas por mes</h2><canvas id="graficoReservasMes"></canvas>
                                            </div>
                                            <div class="chart-box">
                                                <h2>Ingresos por mes</h2><canvas id="graficoIngresosMes"></canvas>
                                            </div>
                                            <div class="chart-box">
                                                <h2>Top 5 clientes</h2><canvas id="graficoTopClientes"></canvas>
                                            </div>

                                        </div>
                                        <!--

                                        <div class="chart-box">
                                            <h2>Uso por tipo de plaza</h2>
                                            <canvas id="graficoTipoPlaza"></canvas>
                                        </div>

                                        <div class="chart-box">
                                            <h2>Ingresos por tipo de plaza</h2>
                                            <canvas id="graficoIngresosTipo"></canvas>
                                        </div>

                                        <div class="chart-box full">
                                            <h2>Reservas por mes</h2>
                                            <canvas id="graficoReservasMes"></canvas>
                                        </div>

                                        <div class="chart-box full">
                                            <h2>Ingresos por mes</h2>
                                            <canvas id="graficoIngresosMes"></canvas>
                                        </div>

                                        <div class="chart-box full">
                                            <h2>Top 5 clientes</h2>
                                            <canvas id="graficoTopClientes"></canvas>
                                        </div>
                                        <div class="chart-box">
                                            <h2>Reservas por Estado</h2>
                                            <canvas id="graficoEstadoReserva"></canvas>
                                        </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            include('ModalDetallesReserva.html');
            include('ModalCrearFactura.php');
            ?>
        </div>

        <?php include 'bases/PageJs.html'; ?>
        <script>
            // ------------------ 1. Uso por tipo de plaza ------------------
            fetch("../acciones/api/reservas_tipo_plaza.php")
                .then(r => r.json())
                .then(data => {
                    new Chart(document.getElementById("graficoTipoPlaza"), {
                        type: "pie",
                        data: {
                            labels: data.map(x => x.tipo_plaza),
                            datasets: [{
                                data: data.map(x => x.cantidad)
                            }]
                        }
                    });
                });

            // ------------------ 2. Ingresos por tipo plaza ------------------
            fetch("../acciones/api/ingresos_tipo_plaza.php")
                .then(r => r.json())
                .then(data => {
                    // Filtrar datos válidos (evita "desconocido")
                    const datosFiltrados = data.filter(x => x.tipo_plaza && x.total !== null);

                    const labels = datosFiltrados.map(x => x.tipo_plaza);
                    const valores = datosFiltrados.map(x => x.total);

                    // Generar colores únicos
                    const colores = labels.map((_, i) => {
                        const r = Math.floor(Math.random() * 200 + 30);
                        const g = Math.floor(Math.random() * 200 + 30);
                        const b = Math.floor(Math.random() * 200 + 30);
                        return `rgba(${r}, ${g}, ${b}, 0.8)`;
                    });

                    new Chart(document.getElementById("graficoIngresosTipo"), {
                        type: "bar",
                        data: {
                            labels: labels,
                            datasets: [{
                                label: "Ingresos por tipo de plaza",
                                data: valores,
                                backgroundColor: colores,
                                borderColor: colores.map(c => c.replace("0.8", "1")),
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            },
                            plugins: {
                                legend: {
                                    display: true
                                },
                                tooltip: {
                                    enabled: true
                                }
                            }
                        }
                    });
                });

            // ------------------ 3. Reservas por mes ------------------
fetch("../acciones/api/reservas_por_mes.php")
  .then(r => r.json())
  .then(data => {
    new Chart(document.getElementById("graficoReservasMes"), {
      type: "line",
      data: {
        labels: data.map(x => x.mes),
        datasets: [{
          label: "", // también puedes dejarlo vacío
          data: data.map(x => x.total),
          fill: false,
          borderColor: "rgba(54, 162, 235, 1)",
          backgroundColor: "rgba(54, 162, 235, 0.2)",
          tension: 0.3
        }]
      },
      options: {
        plugins: {
          legend: {
            display: false // 👈 oculta la leyenda
          }
        },
        responsive: true,
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  });

// ------------------ 4. Ingresos por mes ------------------
fetch("../acciones/api/ingresos_por_mes.php")
  .then(r => r.json())
  .then(data => {
    new Chart(document.getElementById("graficoIngresosMes"), {
      type: "line",
      data: {
        labels: data.map(x => x.mes),
        datasets: [{
          label: "", // 🔇 sin texto en la leyenda
          data: data.map(x => x.ingresos),
          fill: false,
          borderColor: "rgba(75, 192, 192, 1)",
          backgroundColor: "rgba(75, 192, 192, 0.2)",
          tension: 0.3
        }]
      },
      options: {
        plugins: {
          legend: {
            display: false // 🔒 oculta la leyenda completamente
          }
        },
        responsive: true,
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
  });


            // ------------------ 5. Top clientes ------------------
            fetch("../acciones/api/top_clientes.php")
                .then(r => r.json())
                .then(data => {
                    const colores = data.map((_, i) => {
                        const r = Math.floor(Math.random() * 200 + 30);
                        const g = Math.floor(Math.random() * 200 + 30);
                        const b = Math.floor(Math.random() * 200 + 30);
                        return `rgba(${r}, ${g}, ${b}, 0.8)`;
                    });

                    new Chart(document.getElementById("graficoTopClientes"), {
                        type: "bar",
                        data: {
                            labels: data.map(x => x.cliente),
                            datasets: [{
                                label: "Reservas",
                                data: data.map(x => x.reservas),
                                backgroundColor: colores,
                                borderColor: colores.map(c => c.replace("0.8", "1")),
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                });
            // ------------------ 6. Reservas por estado ------------------
            fetch("../acciones/api/reservas_por_estado.php")
                .then(r => r.json())
                .then(data => {

                    // Mapeo de estados
                    const estadosMap = {
                        "0": "Pendiente",
                        "1": "Activa",
                        "2": "Finalizada"
                    };

                    // Cambiar los nombres antes de graficar
                    const labels = data.map(x => estadosMap[x.estado_reserva] || "Desconocido");
                    const cantidades = data.map(x => x.cantidad);
                    // Colores personalizados según el estado
                    const colores = labels.map(label => {
                        if (label === "Pendiente") return "rgba(255, 205, 86, 0.8)"; // Amarillo
                        if (label === "Activa") return "rgba(75, 192, 192, 0.8)"; // Verde
                        if (label === "Finalizada") return "rgba(54, 162, 235, 0.8)"; // Azul
                        return "rgba(201, 203, 207, 0.8)"; // Gris default
                    });
                    new Chart(document.getElementById("graficoEstadoReserva"), {
                        type: "pie",
                        data: {
                            labels: labels,
                            datasets: [{
                                label: "Cantidad",
                                data: cantidades,
                                backgroundColor: colores,
                                borderColor: colores.map(c => c.replace("0.8", "1")),
                                borderWidth: 1
                            }]
                        }
                    });
                });
        </script>
        <script src="../assets/custom/js/tabla_reservas.js"></script>
        <script>
            $(document).ready(function() {
                $("#tablaHistorialReservas").DataTable({
                    language: {
                        url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json",
                    },
                });
            });
        </script>
    </body>

    </html>
<?php
} else { ?>
    <script type="text/javascript">
        location.href = "../acciones/login/exit.php";
    </script>
<?php }  ?>