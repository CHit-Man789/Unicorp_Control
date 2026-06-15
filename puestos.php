<?php

include("conexion.php");

/* ========================= */
/* INSERTAR PUESTO */
/* ========================= */

if(isset($_POST['guardar_puesto'])){

    // RECIBIR DATOS

    $nombre_puesto = $_POST['nombre_puesto'];

    $latitud = $_POST['latitud'];

    $longitud = $_POST['longitud'];

    $descripcion = $_POST['descripcion'];

    // INSERTAR EN MYSQL

    $sql = "
    INSERT INTO puestos
    (
        nombre_puesto,
        latitud,
        longitud,
        descripcion
    )
    VALUES
    (
        '$nombre_puesto',
        '$latitud',
        '$longitud',
        '$descripcion'
    )
    ";

    // EJECUTAR

    if($conexion->query($sql)){

        // RECARGAR PÁGINA

        header("Location: puestos.php");

        exit();

    }else{

        echo "
        Error al registrar puesto
        ";

    }

}

?>

?>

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

            <a href="turnos.php">
                <i class="fa fa-calendar"></i>
                <span>Turnos</span>
            </a>

            <a href="puestos.php"  class="active">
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

            <h1>Gestión de Puestos</h1>

            <button
            class="btn-add"
            onclick="abrirModalPuesto()">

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
                    <th>Nombre Puesto</th>
                    <th>Latitud</th>
                    <th>Longitud</th>
                    <th>Descripción</th>
                    <th>Acciones</th>

                </tr>

                </thead>

                <tbody>

                <?php

                $sql = "SELECT * FROM puestos";

                $resultado = $conexion->query($sql);

                if($resultado->num_rows > 0){

                    while($fila = $resultado->fetch_assoc()){

                ?>

                <tr>

                    <!-- ID -->

                    <td>

                        <?= $fila['id_puesto']; ?>

                    </td>

                    <!-- NOMBRE PUESTO -->

                    <td>

                        <?= $fila['nombre_puesto']; ?>

                    </td>

                    <!-- LATITUD -->

                    <td>

                        <?= $fila['latitud']; ?>

                    </td>

                    <!-- LONGITUD -->

                    <td>

                        <?= $fila['longitud']; ?>

                    </td>

                    <!-- DESCRIPCIÓN -->

                    <td>

                        <?= $fila['descripcion']; ?>

                    </td>

                    <!-- ACCIONES -->

                    <td>

                        <div class="acciones">

                            <!-- EDITAR -->

                            <button class="btn-edit">

                                <i class="fa fa-pen"></i>

                            </button>

                            <!-- ELIMINAR -->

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

                        No existen puestos registrados.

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
    <!-- MODAL puesto -->
    <!-- ========================= -->

    <div class="modal" id="modalPuesto">

        <div class="modal-content">

            <span
            class="close"
            onclick="cerrarModalPuesto()">

                &times;

            </span>

            <h2>Nuevo Puesto</h2>

            <form method="POST">

                <!-- NOMBRE -->

                <div class="form-group">

                    <label>Nombre del Puesto</label>

                    <input
                    type="text"
                    name="nombre_puesto"
                    required>

                </div>

                <!-- LATITUD -->

                <div class="form-group">

                    <label>Latitud</label>

                    <input
                    type="text"
                    name="latitud"
                    placeholder="-16.495545"
                    required>

                </div>

                <!-- LONGITUD -->

                <div class="form-group">

                    <label>Longitud</label>

                    <input
                    type="text"
                    name="longitud"
                    placeholder="-68.133622"
                    required>

                </div>

                <!-- DESCRIPCIÓN -->

                <div class="form-group">

                    <label>Descripción</label>

                    <textarea
                    name="descripcion"></textarea>

                </div>

                <!-- BOTÓN -->

                <button
                type="submit"
                name="guardar_puesto"
                class="btn-save">

                    Guardar Puesto

                </button>

            </form>

        </div>

    </div>
</body>
<script>

function abrirModalPuesto(){

    document.getElementById(
    "modalPuesto"
    ).style.display = "block";

}

function cerrarModalPuesto(){

    document.getElementById(
    "modalPuesto"
    ).style.display = "none";

}

/* CERRAR SI HACE CLICK FUERA */

window.onclick = function(event){

    let modal = document.getElementById(
    "modalPuesto"
    );

    if(event.target == modal){

        modal.style.display = "none";

    }

}

</script>
</html>