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
/* VALIDAR ROL */
/* ===================================== */

if($_SESSION['rol'] != 3){

    header("Location: ../dashboard.php");
    exit();

}

/* ===================================== */
/* OBTENER GUARDIA */
/* ===================================== */

$id_usuario = $_SESSION['id_usuario'];

$sql = "
SELECT
    id_guardia,
    nombre,
    apellido
FROM guardias
WHERE id_usuario = ?
";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "i",
    $id_usuario
);

$stmt->execute();

$guardia =
$stmt->get_result()->fetch_assoc();

if(!$guardia){

    die("
        <h2>
            No existe un guardia asociado a este usuario.
        </h2>
    ");

}

$id_guardia = $guardia['id_guardia'];

/* ===================================== */
/* HISTORIAL COMPLETO */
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

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Mi Historial - UNICORPTEC</title>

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
/* ESTADOS */
/* ========================= */

.presente{

    color:#198754;
    font-weight:bold;

}

.retraso{

    color:#fd7e14;
    font-weight:bold;

}

.ausente{

    color:#dc3545;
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

        <a href="index.php">

            <i class="fa fa-house"></i>

            <span>Dashboard</span>

        </a>

        <a href="registrar_asistencia.php">

            <i class="fa fa-qrcode"></i>

            <span>Registrar Asistencia</span>

        </a>

        <a href="mi_historial.php" class="active">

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

        <h1>Mi Historial</h1>

    </div>

    <div class="table-container">

        <h3 style="margin-bottom:20px;">

            Historial Completo de Asistencias

        </h3>

        <table>

            <thead>

                <tr>

                    <th>Fecha</th>

                    <th>Hora Entrada</th>

                    <th>Hora Salida</th>

                    <th>Estado</th>

                </tr>

            </thead>

            <tbody>

            <?php

            if($historial->num_rows > 0){

                while(
                    $fila =
                    $historial->fetch_assoc()
                ){

            ?>

            <tr>

                <td>

                    <?= date(
                        "d/m/Y",
                        strtotime(
                            $fila['fecha']
                        )
                    ); ?>

                </td>

                <td>

                    <?= $fila['hora_entrada']
                    ? $fila['hora_entrada']
                    : '-'; ?>

                </td>

                <td>

                    <?= $fila['hora_salida']
                    ? $fila['hora_salida']
                    : '-'; ?>

                </td>

                <td
                class="<?=
                strtolower(
                    $fila['estado']
                );
                ?>">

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