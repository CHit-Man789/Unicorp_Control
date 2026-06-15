<?php
session_start();

// VALIDAR SESIÓN



?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reportes - UNICORPTEC</title>

    <!-- ICONOS -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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

        /* ========================= */
        /* SIDEBAR */
        /* ========================= */

        .sidebar{
            width:250px;
            height:100vh;
            background:linear-gradient(180deg,#001B44,#003A8C);
            position:fixed;
            left:0;
            top:0;
            color:white;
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

        .menu a{
            display:flex;
            align-items:center;
            gap:15px;
            padding:15px 25px;
            color:white;
            text-decoration:none;
            transition:0.3s;
        }

        .menu a:hover,
        .menu .active{
            background:rgba(255,255,255,0.15);
        }

        /* ========================= */
        /* MAIN */
        /* ========================= */

        .main{
            margin-left:250px;
            width:100%;
            padding:30px;
        }

        .topbar{
            margin-bottom:30px;
        }

        .topbar h1{
            color:#222;
        }

        /* ========================= */
        /* FILTROS */
        /* ========================= */

        .filters{
            background:white;
            padding:20px;
            border-radius:15px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
            margin-bottom:25px;

            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:20px;
            align-items:end;
        }

        .form-group{
            display:flex;
            flex-direction:column;
        }

        .form-group label{
            margin-bottom:8px;
            color:#444;
            font-weight:600;
        }

        .form-group select,
        .form-group input{
            padding:12px;
            border:1px solid #ccc;
            border-radius:10px;
            outline:none;
        }

        .btn-generate{
            background:#0d6efd;
            color:white;
            border:none;
            padding:12px;
            border-radius:10px;
            cursor:pointer;
            transition:0.3s;
        }

        .btn-generate:hover{
            background:#0b5ed7;
        }

        /* ========================= */
        /* TABLA */
        /* ========================= */

        .table-container{
            background:white;
            padding:20px;
            border-radius:15px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table thead{
            background:#f4f6f9;
        }

        table th{
            padding:15px;
            text-align:left;
            color:#333;
        }

        table td{
            padding:15px;
            border-bottom:1px solid #eee;
            color:#555;
        }

        .presente{
            color:#28a745;
            font-weight:bold;
        }

        .tarde{
            color:#ffc107;
            font-weight:bold;
        }

        /* ========================= */
        /* RESPONSIVE */
        /* ========================= */

        @media(max-width:900px){

            .sidebar{
                width:80px;
            }

            .sidebar span,
            .logo h2,
            .logo span{
                display:none;
            }

            .main{
                margin-left:80px;
            }
        }

    </style>

</head>

<body>

    <!-- ========================= -->
    <!-- SIDEBAR -->
    <!-- ========================= -->

    <div class="sidebar">

        <div class="logo">
            <h2>UNICORPTEC</h2>
            <span>Seguridad Privada</span>
        </div>

        <div class="menu">

            <a href="dashboard.php">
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

            <a href="reportes.php" class="active">
                <i class="fa fa-file-lines"></i>
                <span>Reportes</span>
            </a>

            <a href="usuarios.php">
                <i class="fa fa-user"></i>
                <span>Usuarios</span>
            </a>

            <a href="logout.php">
                <i class="fa fa-right-from-bracket"></i>
                <span>Cerrar Sesión</span>
            </a>

        </div>

    </div>

    <!-- ========================= -->
    <!-- MAIN -->
    <!-- ========================= -->

    <div class="main">

        <!-- TITULO -->

        <div class="topbar">

            <h1>Reportes</h1>

        </div>

        <!-- FILTROS -->

        <div class="filters">

            <div class="form-group">

                <label>Tipo de Reporte</label>

                <select>
                    <option>Asistencias</option>
                    <option>Turnos</option>
                    <option>Incidencias</option>
                </select>

            </div>

            <div class="form-group">

                <label>Fecha Inicio</label>

                <input type="date">

            </div>

            <div class="form-group">

                <label>Fecha Fin</label>

                <input type="date">

            </div>

            <button class="btn-generate">
                <i class="fa fa-file"></i>
                Generar
            </button>

        </div>

        <!-- TABLA -->

        <div class="table-container">

            <table>

                <thead>

                    <tr>
                        <th>Guardia</th>
                        <th>Turno</th>
                        <th>Fecha</th>
                        <th>Hora Entrada</th>
                        <th>Hora Salida</th>
                        <th>Estado</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td>Juan Pérez</td>
                        <td>Mañana</td>
                        <td>11/05/2025</td>
                        <td>08:01</td>
                        <td>14:00</td>

                        <td class="presente">
                            Presente
                        </td>

                    </tr>

                    <tr>

                        <td>Luis Mamani</td>
                        <td>Tarde</td>
                        <td>11/05/2025</td>
                        <td>14:05</td>
                        <td>22:00</td>

                        <td class="tarde">
                            Tarde
                        </td>

                    </tr>

                    <tr>

                        <td>Pedro Lima</td>
                        <td>Noche</td>
                        <td>11/05/2025</td>
                        <td>22:00</td>
                        <td>06:00</td>

                        <td class="presente">
                            Presente
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>