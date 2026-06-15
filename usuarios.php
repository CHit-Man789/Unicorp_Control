<?php
session_start();
include "conexion.php";
// VALIDAR SESIÓN

/* ========================= */
/* INSERTAR USUARIO */
/* ========================= */

if (isset($_POST['guardar_usuario'])) {

    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);
    $rol = $_POST['rol'];

    // VALIDAR CAMPOS

    if (
        empty($nombre) ||
        empty($correo) ||
        empty($password)
    ) {

        $mensaje = "Todos los campos son obligatorios.";

    } else {

        // ENCRIPTAR CONTRASEÑA

        $passwordHash = password_hash(
            $password,
            PASSWORD_BCRYPT
        );

        // INSERTAR

        $sql = "INSERT INTO usuarios
        (
            nombre,
            correo,
            contrasena,
            estado,
            id_rol
        )
        VALUES
        (
            ?,
            ?,
            ?,
            'Activo',
            ?
        )";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param(
            "sssi",
            $nombre,
            $correo,
            $passwordHash,
            $rol
        );

        if ($stmt->execute()) {

            $mensaje = "Usuario registrado correctamente.";

        } else {

            $mensaje = "Error al registrar.";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Usuarios - UNICORPTEC</title>

    <!-- ICONOS -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!--SIDE BAR CSS -->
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

        .activo{
            color:#28a745;
            font-weight:bold;
        }

        .inactivo{
            color:#dc3545;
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
<!-- ========================= -->
<!-- MODAL -->
<!-- ========================= -->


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

    <!-- ========================= -->
    <!-- MAIN -->
    <!-- ========================= -->

    <div class="main">

        <!-- TOPBAR -->

        <div class="topbar">

            <h1>Gestión de Usuarios</h1>

        <button
        class="btn-add"
        onclick="abrirModal()">

            <i class="fa fa-plus"></i>
            Nuevo Usuario

        </button>

        </div>

        <!-- TABLA -->

        <div class="table-container">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                </thead>
                <tbody>
                <?php

                $sql = "
                SELECT 
                    usuarios.id_usuario,
                    usuarios.nombre,
                    usuarios.correo,
                    usuarios.estado,
                    roles.nombre_rol
                FROM usuarios
                INNER JOIN roles
                ON usuarios.id_rol = roles.id_rol
                ";

                $resultado = $conexion->query($sql);

                if ($resultado->num_rows > 0) {

                    while ($fila = $resultado->fetch_assoc()) {

                ?>

                <tr>

                    <td>
                        <?= $fila['id_usuario']; ?>
                    </td>

                    <td>
                        <?= $fila['nombre']; ?>
                    </td>

                    <td>
                        <?= $fila['correo']; ?>
                    </td>

                    <td>
                        <?= $fila['nombre_rol']; ?>
                    </td>

                    <td class="<?= strtolower($fila['estado']); ?>">

                        <?= $fila['estado']; ?>

                    </td>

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

                } else {

                ?>

                <tr>

                    <td colspan="6">

                        No existen usuarios registrados.

                    </td>

                </tr>

                <?php

                }

                ?>

                </tbody>

            </table>

        </div>

    </div>
    
    <div class="modal" id="modalUsuario">

    <div class="modal-content">

        <span class="close"
        onclick="cerrarModal()">
            &times;
        </span>

        <h2>Nuevo Usuario</h2>

        <form method="POST">

            <div class="form-group">

                <label>Nombre</label>

                <input
                type="text"
                name="nombre"
                required>

            </div>

            <div class="form-group">

                <label>Correo</label>

                <input
                type="email"
                name="correo"
                required>

            </div>

            <div class="form-group">

                <label>Contraseña</label>

                <input
                type="password"
                name="password"
                required>

            </div>

            <div class="form-group">

                <label>Rol</label>

                <select name="rol">

                    <option value="1">
                        Administrador
                    </option>

                    <option value="2">
                        Supervisor
                    </option>

                    <option value="3">
                        Guardia
                    </option>

                </select>

            </div>

            <button
            type="submit"
            name="guardar_usuario"
            class="btn-save">

                Guardar Usuario

                </button>

            </form>

        </div>

    </div>

    
</body>
        <script>

        function abrirModal(){

            document.getElementById(
            "modalUsuario"
            ).style.display = "block";

        }

        function cerrarModal(){

            document.getElementById(
            "modalUsuario"
            ).style.display = "none";

        }

        </script>
</html>