<?php

session_start();

include("conexion.php");

/* ========================= */
/* ESTADÍSTICAS */
/* ========================= */

$presentes = $conexion->query("
SELECT COUNT(*) total
FROM asistencias
WHERE estado='Presente'
")->fetch_assoc()['total'];

$retrasos = $conexion->query("
SELECT COUNT(*) total
FROM asistencias
WHERE estado='Retraso'
")->fetch_assoc()['total'];

$ausentes = $conexion->query("
SELECT COUNT(*) total
FROM asistencias
WHERE estado='Ausente'
")->fetch_assoc()['total'];

$total = $conexion->query("
SELECT COUNT(*) total
FROM asistencias
")->fetch_assoc()['total'];

/* ========================= */
/* LISTADO */
/* ========================= */

$sql = "
SELECT

a.id_asistencia,

g.nombre,
g.apellido,
g.ci,

p.nombre_puesto,

a.fecha,
a.hora_entrada,
a.hora_salida,

a.estado,
a.tipo_registro,
a.ubicacion_gps

FROM asistencias a

INNER JOIN guardias g
ON a.id_guardia = g.id_guardia

INNER JOIN puestos p
ON g.id_puesto = p.id_puesto

ORDER BY a.fecha DESC,
a.id_asistencia DESC
";

$resultado = $conexion->query($sql);

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registro de Asistencia - UNICORPTEC</title>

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
    display:flex;
    align-items:center;
    gap:10px;
}

/* ========================= */
/* TARJETAS */
/* ========================= */

.cards{
    display:grid;
    grid-template-columns:
    repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:25px;
}

.card-stat{
    background:white;
    border-radius:15px;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
    text-align:center;
}

.card-stat h3{
    color:#003A8C;
    margin-bottom:10px;
}

.card-stat span{
    font-size:32px;
    font-weight:bold;
    color:#222;
}

/* ========================= */
/* TABLA */
/* ========================= */

.table-container{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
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
    color:#28a745;
    font-weight:bold;
}

.retraso{
    color:#ffc107;
    font-weight:bold;
}

.ausente{
    color:#dc3545;
    font-weight:bold;
}

/* ========================= */
/* BOTONES */
/* ========================= */

.btn-view{
    background:#0d6efd;
    color:white;
    border:none;
    padding:8px 10px;
    border-radius:8px;
    cursor:pointer;
}

.btn-view:hover{
    background:#0b5ed7;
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
            <a href="asistencias.php" class="active" >
                <i class="fa fa-qrcode"></i>
                <span>Asistencias</span>
            </a>
            <a href="puestos_qr.php" >
                <i class="fa fa-qrcode"></i>
                <span>QR Puestos</span>
            </a>
            <a href="incidencias.php" >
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

            <h1>
                <i class="fa fa-arrow-left"></i>
                Registro de Asistencia
            </h1>

        </div>

        <!-- CONTENIDO -->
        <div class="cards">

            <div class="card-stat">

                <h3>Presentes</h3>

                <span><?= $presentes ?></span>

            </div>

            <div class="card-stat">

                <h3>Retrasos</h3>

                <span><?= $retrasos ?></span>

            </div>

            <div class="card-stat">

                <h3>Ausentes</h3>

                <span><?= $ausentes ?></span>

            </div>

            <div class="card-stat">

                <h3>Total</h3>

                <span><?= $total ?></span>

            </div>

        </div>
        <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Guardia</th>

                    <th>CI</th>

                    <th>Puesto</th>

                    <th>Fecha</th>

                    <th>Entrada</th>

                    <th>Salida</th>

                    <th>Estado</th>

                    <th>Tipo</th>

                    <th>Acciones</th>

                </tr>

            </thead>

            <tbody>

            <?php

            if($resultado->num_rows > 0){

                while($fila = $resultado->fetch_assoc()){

            ?>

            <tr>

                <td><?= $fila['id_asistencia']; ?></td>

                <td>

                    <?= $fila['nombre']; ?>
                    <?= $fila['apellido']; ?>

                </td>

                <td><?= $fila['ci']; ?></td>

                <td><?= $fila['nombre_puesto']; ?></td>

                <td><?= $fila['fecha']; ?></td>

                <td><?= $fila['hora_entrada']; ?></td>

                <td><?= $fila['hora_salida']; ?></td>

                <td><?= $fila['estado']; ?></td>

                <td><?= $fila['tipo_registro']; ?></td>

                <td>

                    <button class="btn-view">

                        <i class="fa fa-eye"></i>

                    </button>

                </td>

            </tr>

            <?php

                }

            }else{

            ?>

            <tr>

                <td colspan="10">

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