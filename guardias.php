<?php

session_start();

include("conexion.php");

/* ========================= */
/* INSERTAR GUARDIA */
/* ========================= */

if(isset($_POST['guardar_guardia'])){

    // RECIBIR DATOS

    $nombre = $_POST['nombre'];

    $apellido = $_POST['apellido'];

    $ci = $_POST['ci'];

    $telefono = $_POST['telefono'];

    $id_usuario = $_POST['id_usuario'];

    $id_turno = $_POST['id_turno'];

    $id_puesto = $_POST['id_puesto'];

    // INSERTAR

    $sql = "
    INSERT INTO guardias
    (
        nombre,
        apellido,
        ci,
        telefono,
        estado,
        id_usuario,
        id_turno,
        id_puesto
    )
    VALUES
    (
        '$nombre',
        '$apellido',
        '$ci',
        '$telefono',
        'Disponible',
        '$id_usuario',
        '$id_turno',
        '$id_puesto'
    )
    ";

    // EJECUTAR

    if($conexion->query($sql)){

        header("Location: guardias.php");

        exit();

    }else{

        echo "Error al registrar guardia";

    }

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestión de Guardias - UNICORPTEC</title>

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
            border-radius:15px;
            padding:20px;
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
            font-size:15px;
        }

        table td{
            padding:15px;
            border-bottom:1px solid #eee;
            color:#555;
        }

        .estado{
            color:green;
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

            <a href="guardias.php" class="active">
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
            <a href="incidencias.php">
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

            <h1>Gestión de Guardias</h1>

            <button
            class="btn-add"
            onclick="abrirModalGuardia()">

                <i class="fa fa-plus"></i>
                Nuevo Guardia

            </button>

        </div>

        <!-- TABLA -->

        <div class="table-container">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>CI</th>
                        <th>Teléfono</th>
                        <th>Puesto</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                <?php

                $sql = "
                SELECT 
                    *
                FROM guardias
                ";

                $resultado = $conexion->query($sql);

                if($resultado->num_rows > 0){

                    while($fila = $resultado->fetch_assoc()){

                ?>

                <tr>

                    <!-- ID -->

                    <td>

                        <?= $fila['id_guardia']; ?>

                    </td>

                    <!-- NOMBRE -->

                    <td>

                        <?= $fila['nombre'] . ' ' . $fila['apellido']; ?>

                    </td>

                    <!-- CI -->

                    <td>

                        <?= $fila['ci']; ?>

                    </td>

                    <!-- TELÉFONO -->

                    <td>

                        <?= $fila['telefono']; ?>

                    </td>

                    <!-- PUESTO -->

                    <td>

                        <?= $fila['id_puesto']; ?>

                    </td>

                    <!-- ESTADO -->

                    <td class="<?= strtolower($fila['estado']); ?>">

                        <?= $fila['estado']; ?>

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

                    <td colspan="7">

                        No existen guardias registrados.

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
    <!-- MODAL GUARDIA -->
    <!-- ========================= -->

<div class="modal" id="modalGuardia">

    <div class="modal-content">

        <!-- CERRAR -->

        <span
        class="close"
        onclick="cerrarModalGuardia()">

            &times;

        </span>

        <h2>Nuevo Guardia</h2>

        <form method="POST">

            <!-- NOMBRE -->

            <div class="form-group">

                <label>Nombre</label>

                <input
                type="text"
                name="nombre"
                required>

            </div>

            <!-- APELLIDO -->

            <div class="form-group">

                <label>Apellido</label>

                <input
                type="text"
                name="apellido"
                required>

            </div>

            <!-- CI -->

            <div class="form-group">

                <label>CI</label>

                <input
                type="text"
                name="ci"
                required>

            </div>

            <!-- TELÉFONO -->

            <div class="form-group">

                <label>Teléfono</label>

                <input
                type="text"
                name="telefono">

            </div>

            <!-- USUARIO -->

            <div class="form-group">

                <label>Usuario</label>

                <select name="id_usuario" required>

                    <?php

                    $usuarios = $conexion->query(
                    "SELECT * FROM usuarios
                    WHERE id_rol = 3"
                    );

                    while($u = $usuarios->fetch_assoc()){

                    ?>

                    <option value="<?= $u['id_usuario']; ?>">

                        <?= $u['nombre']; ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <!-- TURNO -->

            <div class="form-group">

                <label>Turno</label>

                <select name="id_turno" required>

                    <?php

                    $turnos = $conexion->query(
                    "SELECT * FROM turnos"
                    );

                    while($t = $turnos->fetch_assoc()){

                    ?>

                    <option value="<?= $t['id_turno']; ?>">

                        <?= $t['nombre_turno']; ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <!-- PUESTO -->

            <div class="form-group">

                <label>Puesto</label>

                <select name="id_puesto" required>

                    <?php

                    $puestos = $conexion->query(
                    "SELECT * FROM puestos"
                    );

                    while($p = $puestos->fetch_assoc()){

                    ?>

                    <option value="<?= $p['id_puesto']; ?>">

                        <?= $p['nombre_puesto']; ?>

                    </option>

                    <?php } ?>

                </select>

            </div>

            <!-- BOTÓN -->

            <button
            type="submit"
            name="guardar_guardia"
            class="btn-save">

                Guardar Guardia

            </button>

        </form>

    </div>

</div>

</body>

<script>

function abrirModalGuardia(){

    document.getElementById(
    "modalGuardia"
    ).style.display = "block";

}

function cerrarModalGuardia(){

    document.getElementById(
    "modalGuardia"
    ).style.display = "none";

}

</script>
</html>