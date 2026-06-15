<?php

session_start();

include("../conexion.php");

/* ===================================== */
/* VALIDAR SESIÓN */
/* ===================================== */

if(!isset($_SESSION['id_usuario'])){

    header("Location: ../index.php");
    exit();

}

/* ===================================== */
/* VALIDAR ROL GUARDIA */
/* ===================================== */

if($_SESSION['rol'] != 3){

    header("Location: ../dashboard.php");
    exit();

}

/* ===================================== */
/* USUARIO LOGUEADO */
/* ===================================== */

$id_usuario = $_SESSION['id_usuario'];

$nombre_usuario = $_SESSION['nombre'];

$correo_usuario = $_SESSION['correo'];

$rol_usuario = $_SESSION['nombre_rol'];

/* ===================================== */
/* OBTENER DATOS DEL GUARDIA */
/* ===================================== */

$sql = "
SELECT

    g.id_guardia,
    g.nombre,
    g.apellido,
    g.ci,
    g.telefono,
    g.estado,

    p.id_puesto,
    p.nombre_puesto,
    p.descripcion AS descripcion_puesto,
    p.latitud,
    p.longitud,

    t.id_turno,
    t.nombre_turno,
    t.hora_inicio,
    t.hora_fin

FROM guardias g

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

$resultado = $stmt->get_result();

$guardia = $resultado->fetch_assoc();
$id_guardia = $guardia['id_guardia'];
/* ===================================== */
/* ASISTENCIA DE HOY */
/* ===================================== */

$fecha_hoy = date("Y-m-d");

$sql_asistencia = "
SELECT *
FROM asistencias
WHERE id_guardia = ?
AND fecha = ?
";

$stmt_asistencia = $conexion->prepare($sql_asistencia);

$stmt_asistencia->bind_param(
    "is",
    $id_guardia,
    $fecha_hoy
);

$stmt_asistencia->execute();

$resultado_asistencia =
$stmt_asistencia->get_result();

$asistencia_hoy =
$resultado_asistencia->fetch_assoc();
/* ===================================== */
/* HISTORIAL RECIENTE */
/* ===================================== */

$sql_historial = "
SELECT
    fecha,
    hora_entrada,
    hora_salida,
    estado
FROM asistencias
WHERE id_guardia = ?
ORDER BY fecha DESC
LIMIT 5
";

$stmt_historial = $conexion->prepare(
    $sql_historial
);

$stmt_historial->bind_param(
    "i",
    $id_guardia
);

$stmt_historial->execute();

$historial =
$stmt_historial->get_result();
/* ===================================== */
/* ESTADO DEL DÍA */
/* ===================================== */

$estado_asistencia = "Pendiente";

$texto_boton = "Registrar Entrada";

if($asistencia_hoy){

    if(
        !empty($asistencia_hoy['hora_entrada']) &&
        empty($asistencia_hoy['hora_salida'])
    ){

        $estado_asistencia = "En Turno";

        $texto_boton = "Registrar Salida";

    }

    elseif(
        !empty($asistencia_hoy['hora_entrada']) &&
        !empty($asistencia_hoy['hora_salida'])
    ){

        $estado_asistencia = "Finalizado";

        $texto_boton = "Asistencia Completa";

    }

}
/* ===================================== */
/* VALIDAR EXISTENCIA */
/* ===================================== */

if(!$guardia){

    die("
        <h2>
            No existe un guardia asociado a este usuario.
        </h2>
    ");

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Panel Guardia - UNICORPTEC</title>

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
/* CARDS */
/* ========================= */

.cards{
    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:white;
    border-radius:15px;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.card h3{
    color:#003A8C;
    margin-bottom:15px;
}

.card p{
    color:#555;
    line-height:1.8;
}

.btn-asistencia{

    display:inline-block;

    margin-top:10px;

    background:#0d6efd;

    color:white;

    text-decoration:none;

    padding:12px 18px;

    border-radius:10px;

    transition:0.3s;
}

.btn-asistencia:hover{
    background:#0b5ed7;
}

/* ========================= */
/* HISTORIAL */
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

        <a href="index.php" class="active">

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

        <a href="mi_perfil.php">

            <i class="fa fa-user"></i>

            <span>Mi Perfil</span>

        </a>

        <a href="../logout.php">

            <i class="fa fa-right-from-bracket"></i>

            <span>Cerrar Sesión</span>

        </a>

    </div>

</div>

<!-- ========================= -->
<!-- MAIN -->
<!-- ========================= -->

<div class="main">

    <div class="topbar">

        <h1>Panel del Guardia</h1>

    </div>

    <!-- CARDS -->

    <div class="cards">

        <div class="card">

            <h3>
                <i class="fa fa-user"></i>
                Información
            </h3>

            <p>

                <strong>Nombre:</strong>

                <?= $guardia['nombre']; ?>
                <?= $guardia['apellido']; ?>

                <br>
                <strong>
                    Estado:

                </strong>
                <?= $guardia['estado']; ?>

            </p>

        </div>

        <div class="card">

            <h3>
                <i class="fa fa-location-dot"></i>
                Puesto
            </h3>

            <p>

                <strong>

                    <?= $guardia['nombre_puesto']; ?>

                </strong>

                <br>

                <?= $guardia['descripcion_puesto']; ?>

            </p>

        </div>

        <div class="card">

            <h3>
                <i class="fa fa-clock"></i>
                Turno
            </h3>

            <p>

                <?= $guardia['nombre_turno']; ?>

                <br>

                <?= $guardia['hora_inicio']; ?>

                -

                <?= $guardia['hora_fin']; ?>

            </p>

        </div>

        <div class="card">

            <h3>
                <i class="fa fa-qrcode"></i>
                Asistencia
            </h3>

            <p>

            Estado:

            <strong>

                <?= $estado_asistencia; ?>

            </strong>

            </p>

            <?php if($estado_asistencia != "Finalizado"){ ?>

            <a
            href="registrar_asistencia.php"
            class="btn-asistencia">

                <?= $texto_boton; ?>

            </a>

            <?php }else{ ?>

            <a
            href="#"
            class="btn-asistencia"
            style="background:#198754;pointer-events:none;">

                ✓ Asistencia Completa

            </a>

            <?php } ?>

        </div>

    </div>

    <!-- HISTORIAL -->

    <div class="table-container">

        <h3 style="margin-bottom:20px;">
            Historial Reciente
        </h3>

        <table>

            <thead>

                <tr>

                    <th>Fecha</th>

                    <th>Entrada</th>

                    <th>Salida</th>

                    <th>Estado</th>

                </tr>

            </thead>

            <tbody>

            <?php

            if($historial->num_rows > 0){

                while($fila = $historial->fetch_assoc()){

            ?>

            <tr>

                <td>

                    <?= date(
                        "d/m/Y",
                        strtotime($fila['fecha'])
                    ); ?>

                </td>

                <td>

                    <?= $fila['hora_entrada']; ?>

                </td>

                <td>

                    <?= $fila['hora_salida']
                    ? $fila['hora_salida']
                    : '-'; ?>

                </td>

                <td>

                    <?= $fila['estado']; ?>

                </td>

            </tr>

            <?php

                }

            }else{

            ?>

            <tr>

                <td colspan="4">

                    No existen asistencias registradas.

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