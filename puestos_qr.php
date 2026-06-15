<?php

include("conexion.php");

/* ========================= */
/* GENERAR QR */
/* ========================= */

if(isset($_GET['generar'])){

    $id_puesto = intval($_GET['generar']);

    include("phpqrcode/qrlib.php");

    $ruta = "qr_codes/";

    if(!file_exists($ruta)){
        mkdir($ruta,0777,true);
    }

    $archivo = $ruta . "puesto_" . $id_puesto . ".png";

    QRcode::png(
        $id_puesto,
        $archivo,
        QR_ECLEVEL_H,
        10
    );

    header("Location: puestos_qr.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>QR de Puestos - UNICORPTEC</title>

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
    margin-bottom:25px;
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
}

table td{
    padding:15px;
    border-bottom:1px solid #eee;
}

.qr-img{
    width:90px;
}

.btn-generate{
    background:#0d6efd;
    color:white;
    padding:10px 15px;
    border-radius:8px;
    text-decoration:none;
}

.btn-download{
    background:#198754;
    color:white;
    padding:10px 15px;
    border-radius:8px;
    text-decoration:none;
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

<!-- SIDEBAR -->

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
            <a href="puestos.php" >
                <i class="fa fa-file-lines"></i>
                <span>Puestos</span>
            </a>
            <a href="asistencias.php">
                <i class="fa fa-qrcode"></i>
                <span>Asistencias</span>
            </a>
            <a href="puestos_qr.php" class="active">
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

<!-- MAIN -->

<div class="main">

    <div class="topbar">

        <h1>Generador QR de Puestos</h1>

    </div>

    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Puesto</th>

                    <th>QR</th>

                    <th>Acción</th>

                </tr>

            </thead>

            <tbody>

            <?php

            $sql = "
            SELECT *
            FROM puestos
            ";

            $resultado = $conexion->query($sql);

            while($fila = $resultado->fetch_assoc()){

                $archivo =
                "qr_codes/puesto_"
                .$fila['id_puesto']
                .".png";

            ?>

            <tr>

                <td>

                    <?= $fila['id_puesto']; ?>

                </td>

                <td>

                    <?= $fila['nombre_puesto']; ?>

                </td>

                <td>

                    <?php

                    if(file_exists($archivo)){

                    ?>

                    <img
                    src="<?= $archivo; ?>"
                    class="qr-img">

                    <?php

                    }else{

                        echo "No generado";

                    }

                    ?>

                </td>

                <td>

                    <?php

                    if(file_exists($archivo)){

                    ?>

                    <a
                    href="<?= $archivo; ?>"
                    download
                    class="btn-download">

                        Descargar

                    </a>

                    <?php

                    }else{

                    ?>

                    <a
                    href="?generar=<?= $fila['id_puesto']; ?>"
                    class="btn-generate">

                        Generar QR

                    </a>

                    <?php

                    }

                    ?>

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