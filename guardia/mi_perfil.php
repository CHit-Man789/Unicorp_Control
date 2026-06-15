<?php

session_start();

include("../conexion.php");

/* ========================= */
/* VALIDAR SESIÓN */
/* ========================= */

if(!isset($_SESSION['id_usuario'])){

    header("Location: ../index.php");
    exit();

}

if($_SESSION['rol'] != 3){

    header("Location: ../dashboard.php");
    exit();

}

$id_usuario = $_SESSION['id_usuario'];

$mensaje = "";

/* ========================= */
/* GUARDAR CAMBIOS */
/* ========================= */

if(isset($_POST['guardar'])){

    $telefono = trim($_POST['telefono']);
    $correo = trim($_POST['correo']);

    /* ACTUALIZAR GUARDIA */

    $sql = "
    UPDATE guardias
    SET telefono = ?
    WHERE id_usuario = ?
    ";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "si",
        $telefono,
        $id_usuario
    );

    $stmt->execute();

    /* ACTUALIZAR CORREO */

    $sql = "
    UPDATE usuarios
    SET correo = ?
    WHERE id_usuario = ?
    ";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "si",
        $correo,
        $id_usuario
    );

    $stmt->execute();

    $_SESSION['correo'] = $correo;

    $mensaje = "Datos actualizados correctamente.";

}

/* ========================= */
/* OBTENER DATOS */
/* ========================= */

$sql = "
SELECT

    u.correo,

    g.nombre,
    g.apellido,
    g.ci,
    g.telefono,
    g.estado,

    p.nombre_puesto,

    t.nombre_turno

FROM guardias g

INNER JOIN usuarios u
ON g.id_usuario = u.id_usuario

INNER JOIN puestos p
ON g.id_puesto = p.id_puesto

INNER JOIN turnos t
ON g.id_turno = t.id_turno

WHERE g.id_usuario = ?
";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "i",
    $id_usuario
);

$stmt->execute();

$datos = $stmt
->get_result()
->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Mi Perfil</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f4f6f9;
    display:flex;
}

/* SIDEBAR */

.sidebar{
    width:250px;
    height:100vh;
    background:linear-gradient(180deg,#001B44,#003A8C);
    position:fixed;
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
}

.menu a{
    display:flex;
    align-items:center;
    gap:15px;
    padding:15px 25px;
    color:white;
    text-decoration:none;
}

.menu a:hover,
.menu .active{
    background:rgba(255,255,255,0.15);
}

/* MAIN */

.main{
    margin-left:250px;
    width:100%;
    padding:30px;
}

.topbar{
    margin-bottom:25px;
}

.topbar h1{
    color:#222;
}

/* CARD */

.card{

    max-width:700px;

    background:white;

    border-radius:15px;

    padding:25px;

    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.form-group{

    margin-bottom:18px;
}

.form-group label{

    display:block;

    margin-bottom:8px;

    font-weight:bold;

    color:#444;
}

.form-group input{

    width:100%;

    padding:12px;

    border:1px solid #ccc;

    border-radius:10px;
}

.readonly{

    background:#f4f6f9;
}

.btn-save{

    background:#0d6efd;

    color:white;

    border:none;

    padding:12px 20px;

    border-radius:10px;

    cursor:pointer;
}

.btn-save:hover{

    background:#0b5ed7;
}

.success{

    background:#d1e7dd;

    color:#0f5132;

    padding:15px;

    border-radius:10px;

    margin-bottom:20px;
}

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

<div class="sidebar">

    <div class="logo">

        <h2>UNICORPTEC</h2>

        <span>Seguridad Privada</span>

    </div>

    <div class="menu">

        <a href="index.php">

            <i class="fa fa-house"></i>

            <span>Dashboard</span>

        </a>

        <a href="registrar_asistencia.php">

            <i class="fa fa-qrcode"></i>

            <span>Registrar Asistencia</span>

        </a>

        <a href="mi_historial.php">

            <i class="fa fa-clock-rotate-left"></i>

            <span>Mi Historial</span>

        </a>

        <a href="mi_perfil.php" class="active">

            <i class="fa fa-user"></i>

            <span>Mi Perfil</span>

        </a>

        <a href="../logout.php">

            <i class="fa fa-right-from-bracket"></i>

            <span>Cerrar Sesión</span>

        </a>

    </div>

</div>

<div class="main">

    <div class="topbar">

        <h1>Mi Perfil</h1>

    </div>

    <div class="card">

        <?php if(!empty($mensaje)){ ?>

            <div class="success">

                <?= $mensaje; ?>

            </div>

        <?php } ?>

        <form method="POST">

            <div class="form-group">

                <label>Nombre</label>

                <input
                type="text"
                value="<?= $datos['nombre']; ?>"
                class="readonly"
                readonly>

            </div>

            <div class="form-group">

                <label>Apellido</label>

                <input
                type="text"
                value="<?= $datos['apellido']; ?>"
                class="readonly"
                readonly>

            </div>

            <div class="form-group">

                <label>CI</label>

                <input
                type="text"
                value="<?= $datos['ci']; ?>"
                class="readonly"
                readonly>

            </div>

            <div class="form-group">

                <label>Teléfono</label>

                <input
                type="text"
                name="telefono"
                value="<?= $datos['telefono']; ?>">

            </div>

            <div class="form-group">

                <label>Correo</label>

                <input
                type="email"
                name="correo"
                value="<?= $datos['correo']; ?>">

            </div>

            <div class="form-group">

                <label>Puesto</label>

                <input
                type="text"
                value="<?= $datos['nombre_puesto']; ?>"
                class="readonly"
                readonly>

            </div>

            <div class="form-group">

                <label>Turno</label>

                <input
                type="text"
                value="<?= $datos['nombre_turno']; ?>"
                class="readonly"
                readonly>

            </div>

            <div class="form-group">

                <label>Estado</label>

                <input
                type="text"
                value="<?= $datos['estado']; ?>"
                class="readonly"
                readonly>

            </div>

            <button
            type="submit"
            name="guardar"
            class="btn-save">

                Guardar Cambios

            </button>

        </form>

    </div>

</div>

</body>
</html>