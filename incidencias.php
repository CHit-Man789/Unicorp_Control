<?php
session_start();

// VALIDAR SESIÓN


include("conexion.php");

/* ========================= */
/* LISTAR INCIDENCIAS */
/* ========================= */

$sql = "

SELECT

    i.id_incidencia,

    g.nombre,
    g.apellido,

    i.tipo_incidencia,
    i.descripcion,
    i.fecha,
    i.estado

FROM incidencias i

INNER JOIN guardias g
ON i.id_guardia = g.id_guardia

ORDER BY i.fecha DESC,
i.id_incidencia DESC

";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestión de Incidencias - UNICORPTEC</title>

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
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
        }

        .topbar h1{
            color:#222;
        }

        .btn-add{
            background:#0d6efd;
            color:white;
            border:none;
            padding:12px 18px;
            border-radius:10px;
            cursor:pointer;
            font-size:14px;
            transition:0.3s;
        }
        .btn-add{
            background:#0d6efd;
            color:white;
            text-decoration:none;
            padding:12px 18px;
            border-radius:10px;
            transition:0.3s;
        }

        .btn-add:hover{
            background:#0b5ed7;
        }

        .btn-add:hover{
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

        .estado-pendiente{
            color:#ffc107;
            font-weight:bold;
        }

        .estado-resuelto{
            color:#28a745;
            font-weight:bold;
        }

        /* ========================= */
        /* BOTONES */
        /* ========================= */

        .acciones{
            display:flex;
            gap:10px;
        }

        .btn-edit{
            background:#0d6efd;
            color:white;
            border:none;
            padding:8px 10px;
            border-radius:7px;
            cursor:pointer;
        }

        .btn-delete{
            background:#dc3545;
            color:white;
            border:none;
            padding:8px 10px;
            border-radius:7px;
            cursor:pointer;
        }

        /* ========================= */
        /* RESPONSIVE */
        /* ========================= */

        @media(max-width:900px){

            .sidebar{
                width:80px;
            }

            .sidebar span,
            .logo span,
            .logo h2{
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
                <i class="fa fa-file-lines"></i>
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
            <a href="incidencias.php" class="active">
                <i class="fa fa-triangle-exclamation"></i>
                <span>Incidencias</span>
            </a>

            <a href="reportes.php">
                <i class="fa fa-file-lines"></i>
                <span>Reportes</span>
            </a>

            <a href="usuarios.php" >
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

        <!-- TOPBAR -->

        <div class="topbar">

            <h1>Gestión de Incidencias</h1>

            <a href="nueva_incidencia.php" class="btn-add">

                <i class="fa fa-plus"></i>

                Nueva Incidencia

            </a>

        </div>

        <!-- TABLA -->

        <div class="table-container">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Guardia</th>
                        <th>Tipo</th>
                        <th>Descripción</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    <?php

                    if($resultado->num_rows > 0){

                        while($fila = $resultado->fetch_assoc()){

                    ?>

                    <tr>

                        <td>

                            <?= $fila['id_incidencia']; ?>

                        </td>

                        <td>

                            <?= $fila['nombre']; ?>
                            <?= $fila['apellido']; ?>

                        </td>

                        <td>

                            <?= $fila['tipo_incidencia']; ?>

                        </td>

                        <td>

                            <?= $fila['descripcion']; ?>

                        </td>

                        <td>

                            <?= date(
                                "d/m/Y",
                                strtotime($fila['fecha'])
                            ); ?>

                        </td>

                        <td class="estado-<?= strtolower($fila['estado']); ?>">

                            <?= $fila['estado']; ?>

                        </td>

                        <td>

                            <div class="acciones">

                                <button class="btn-edit">

                                    <i class="fa fa-pen"></i>

                                </button>

                                <button class="btn-delete">

                                    <i class="fa fa-trash"></i>

                                </button>

                            </div>

                        </td>

                    </tr>

                    <?php

                        }

                    }else{

                    ?>

                    <tr>

                        <td colspan="7">

                            No existen incidencias registradas.

                        </td>

                    </tr>

                    <?php

                    }

                    ?>

                    </tbody>

            </table>

        </div>

    </div>

</body>
</html>