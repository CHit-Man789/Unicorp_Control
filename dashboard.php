<?php
session_start();

// VALIDAR SESIÓN
/*
if (!isset($_SESSION['id_usuario'])) {

    header("Location: index.php");
    exit();
}
*/
//$nombre = $_SESSION['nombre'];
$nombre = "Cristian";
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - UNICORPTEC</title>

    <!-- ICONOS -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CHART JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', sans-serif;
        }

        body{
            background:#f4f6f9;
            display:flex;
        }

        /* ===================== */
        /* SIDEBAR */
        /* ===================== */

        .sidebar{
            width:250px;
            height:100vh;
            background:linear-gradient(180deg,#001B44,#003A8C);
            color:white;
            position:fixed;
            left:0;
            top:0;
            padding-top:20px;
        }

        .logo{
            text-align:center;
            margin-bottom:30px;
        }

        .logo h2{
            font-size:24px;
        }

        .logo span{
            font-size:13px;
            opacity:0.8;
        }

        .menu{
            margin-top:20px;
        }

        .menu a{
            display:flex;
            align-items:center;
            gap:15px;
            color:white;
            text-decoration:none;
            padding:15px 25px;
            transition:0.3s;
        }

        .menu a:hover{
            background:rgba(255,255,255,0.15);
        }

        .menu i{
            width:20px;
        }

        /* ===================== */
        /* MAIN */
        /* ===================== */

        .main{
            margin-left:250px;
            width:100%;
            padding:30px;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
        }

        .topbar h1{
            color:#1a1a1a;
        }

        .user{
            background:white;
            padding:10px 20px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        /* ===================== */
        /* CARDS */
        /* ===================== */

        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            margin-bottom:30px;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:15px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .card h3{
            font-size:16px;
            color:#666;
            margin-bottom:10px;
        }

        .card .number{
            font-size:35px;
            font-weight:bold;
            color:#003A8C;
        }

        /* ===================== */
        /* GRAFICOS */
        /* ===================== */

        .charts{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:20px;
        }

        .chart-box{
            background:white;
            padding:20px;
            border-radius:15px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .chart-box h2{
            margin-bottom:20px;
            font-size:18px;
            color:#333;
        }

        /* RESPONSIVE */

        @media(max-width:900px){

            .sidebar{
                width:80px;
            }

            .sidebar .logo h2,
            .sidebar .logo span,
            .sidebar .menu span{
                display:none;
            }

            .main{
                margin-left:80px;
            }

            .charts{
                grid-template-columns:1fr;
            }
        }

    </style>

</head>

<body>

    <!-- ===================== -->
    <!-- SIDEBAR -->
    <!-- ===================== -->

    <div class="sidebar">

        <div class="logo">
            <h2>UNICORPTEC</h2>
            <span>Seguridad Privada</span>
        </div>

        <div class="menu">

            <a href="dashboard.php" class="active">
                <i class="fa fa-chart-line"></i>
                <span>Dashboard</span>
            </a>

            <a href="guardias.php">
                <i class="fa fa-users"></i>
                <span>Guardias</span>
            </a>

            <a href="turnos.php">
                <i class="fa fa-calendar"></i>
                <span>Turnos</span>
            </a>
            <a href="puestos.php">
                <i class="fa fa-calendar"></i>
                <span>Puestos</span>
            </a>

            <a href="asistencias.php">
                <i class="fa fa-qrcode"></i>
                <span>Asistencias</span>
            </a>
            <a href="puestos_qr.php">
                <i class="fa fa-qrcode"></i>
                <span>QR Puestos</span>
            </a>
            <a href="incidencias.php">
                <i class="fa fa-triangle-exclamation"></i>
                <span>Incidencias</span>
            </a>

            <a href="reportes.php">
                <i class="fa fa-file-lines"></i>
                <span>Reportes</span>
            </a>

            <a href="usuarios.php" class="active">
                <i class="fa fa-user"></i>
                <span>Usuarios</span>
            </a>

            <a href="logout.php">
                <i class="fa fa-right-from-bracket"></i>
                <span>Cerrar Sesión</span>
            </a>

        </div>

    </div>

    <!-- ===================== -->
    <!-- MAIN -->
    <!-- ===================== -->

    <div class="main">

        <!-- TOPBAR -->

        <div class="topbar">

            <h1>Dashboard</h1>

            <div class="user">
                <i class="fa fa-user-circle"></i>
                <?php echo $nombre; ?>
            </div>

        </div>

        <!-- CARDS -->

        <div class="cards">

            <div class="card">
                <h3>Guardias Activos</h3>
                <div class="number">32</div>
            </div>

            <div class="card">
                <h3>Turnos Hoy</h3>
                <div class="number">18</div>
            </div>

            <div class="card">
                <h3>Asistencias Hoy</h3>
                <div class="number">27</div>
            </div>

            <div class="card">
                <h3>Incidencias</h3>
                <div class="number">2</div>
            </div>

        </div>

        <!-- GRAFICOS -->

        <div class="charts">

            <div class="chart-box">

                <h2>Asistencias por Estado</h2>

                <canvas id="pieChart"></canvas>

            </div>

            <div class="chart-box">

                <h2>Asistencias por Turno</h2>

                <canvas id="barChart"></canvas>

            </div>

        </div>

    </div>

    <!-- ===================== -->
    <!-- CHART JS -->
    <!-- ===================== -->

    <script>

        // PIE CHART

        const pie = document.getElementById('pieChart');

        new Chart(pie, {
            type: 'doughnut',
            data: {
                labels: ['Presentes', 'Ausentes', 'Tarde'],
                datasets: [{
                    data: [27, 5, 2],
                    backgroundColor: [
                        '#003A8C',
                        '#dc3545',
                        '#ffc107'
                    ]
                }]
            }
        });

        // BAR CHART

        const bar = document.getElementById('barChart');

        new Chart(bar, {
            type: 'bar',
            data: {
                labels: ['Mañana', 'Tarde', 'Noche'],
                datasets: [{
                    label: 'Asistencias',
                    data: [12, 10, 5],
                    backgroundColor: '#003A8C'
                }]
            }
        });

    </script>

</body>
</html>