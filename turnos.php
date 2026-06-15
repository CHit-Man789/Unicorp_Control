<?php
session_start();

// VALIDAR SESIÓN

include("conexion.php");

/* ========================= */
/* INSERTAR TURNO */
/* ========================= */

if(isset($_POST['guardar_turno'])){

    $nombre_turno = $_POST['nombre_turno'];
    $hora_inicio = $_POST['hora_inicio'];
    $hora_fin = $_POST['hora_fin'];
    $descripcion = $_POST['descripcion'];

    $sql = "
    INSERT INTO turnos
    (
        nombre_turno,
        hora_inicio,
        hora_fin,
        descripcion
    )
    VALUES
    (
        '$nombre_turno',
        '$hora_inicio',
        '$hora_fin',
        '$descripcion'
    )
    ";

    if($conexion->query($sql)){

        header("Location: turnos.php");
        exit();

    }else{

        echo 'Error al registrar turno';

    }

}



?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestión de Turnos - UNICORPTEC</title>

    <!-- ICONOS -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="css/sidebar.css">
    <style>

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
    <link rel="stylesheet" href="css/modal.css">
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

            <a href="turnos.php" class="active">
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

        <!-- TOPBAR -->

        <div class="topbar">

            <h1>Gestión de Turnos</h1>

            <button
            class="btn-add"
            onclick="abrirModalTurno()">

                <i class="fa fa-plus"></i>
                Nuevo Turno

            </button>

        </div>

        <!-- TABLA -->

        <div class="table-container">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Nombre Turno</th>
                        <th>Hora Inicio</th>
                        <th>Hora Fin</th>
                        <th>Descripción</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

            <?php

            $sql = "SELECT * FROM turnos";

            $resultado = $conexion->query($sql);

            if($resultado->num_rows > 0){

                while($fila = $resultado->fetch_assoc()){

            ?>

            <tr>

                <!-- ID -->

                <td>

                    <?= $fila['id_turno']; ?>

                </td>

                <!-- NOMBRE -->

                <td>

                    <?= $fila['nombre_turno']; ?>

                </td>

                <!-- HORA INICIO -->

                <td>

                    <?= $fila['hora_inicio']; ?>

                </td>

                <!-- HORA FIN -->

                <td>

                    <?= $fila['hora_fin']; ?>

                </td>

                <!-- DESCRIPCIÓN -->

                <td>

                    <?= $fila['descripcion']; ?>

                </td>

                <!-- ACCIONES -->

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

                <td colspan="6">

                    No existen turnos registrados.

                </td>

            </tr>

            <?php

            }

            ?>

            </tbody>

            </table>

        </div>

    </div>



    <!-- ========================= -->
    <!-- MODAL TURNO -->
    <!-- ========================= -->

    <div class="modal" id="modalTurno">

        <div class="modal-content">

            <!-- CERRAR -->

            <span
            class="close"
            onclick="cerrarModalTurno()">

                &times;

            </span>

            <h2>Nuevo Turno</h2>

            <form method="POST">

                <!-- NOMBRE -->

                <div class="form-group">

                    <label>Nombre Turno</label>

                    <input
                    type="text"
                    name="nombre_turno"
                    required>

                </div>

                <!-- HORA INICIO -->

                <div class="form-group">

                    <label>Hora Inicio</label>

                    <input
                    type="time"
                    name="hora_inicio"
                    required>

                </div>

                <!-- HORA FIN -->

                <div class="form-group">

                    <label>Hora Fin</label>

                    <input
                    type="time"
                    name="hora_fin"
                    required>

                </div>

                <!-- DESCRIPCIÓN -->

                <div class="form-group">

                    <label>Descripción</label>

                    <input
                    type="text"
                    name="descripcion">

                </div>

                <!-- BOTÓN -->

                <button
                type="submit"
                name="guardar_turno"
                class="btn-save">

                    Guardar Turno

                </button>

            </form>

        </div>

    </div>
</body>
<script>

function abrirModalTurno(){

    document.getElementById(
    "modalTurno"
    ).style.display = "block";

}

function cerrarModalTurno(){

    document.getElementById(
    "modalTurno"
    ).style.display = "none";

}

</script>
</html>