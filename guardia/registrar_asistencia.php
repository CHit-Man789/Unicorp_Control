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
/* OBTENER DATOS DEL GUARDIA */
/* ===================================== */

$id_usuario = $_SESSION['id_usuario'];

$sql = "
SELECT

    g.id_guardia,

    g.nombre,
    g.apellido,

    p.nombre_puesto,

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

$stmt->bind_param("i",$id_usuario);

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


?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Registrar Asistencia</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<script src="https://unpkg.com/html5-qrcode"></script>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f4f6f9;
}

.container{
    max-width:1000px;
    margin:30px auto;
    padding:20px;
}

.header{

    background:white;

    padding:25px;

    border-radius:15px;

    box-shadow:0 5px 15px rgba(0,0,0,.08);

    margin-bottom:20px;
}

.header h1{
    color:#003A8C;
}

.cards{

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(250px,1fr));

    gap:20px;

    margin-bottom:20px;
}

.card{

    background:white;

    padding:20px;

    border-radius:15px;

    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.card h3{

    color:#003A8C;

    margin-bottom:10px;
}

.scanner{

    background:white;

    padding:20px;

    border-radius:15px;

    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

#reader{

    width:100%;
    max-width:500px;

    margin:auto;
}

.resultado{

    margin-top:20px;

    text-align:center;

    font-size:18px;

    font-weight:bold;
}

.success{

    color:green;
}
.gps{
    color:#003A8C;
}

.error{
    color:red;
}
.valido{
    color:green;
    font-weight:bold;
}

.invalido{
    color:red;
    font-weight:bold;
}
.btn-start{

    background:#0d6efd;

    color:white;

    border:none;

    padding:12px 20px;

    border-radius:10px;

    cursor:pointer;

    margin-bottom:20px;
}

.btn-start:hover{

    background:#0b5ed7;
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

</style>

</head>
<input
type="hidden"
id="id_guardia"
value="<?= $id_guardia; ?>">
<body>
<!-- ========================= -->
<!-- SIDEBAR -->
<!-- ========================= -->
<!--
<div class="sidebar">

    <div class="logo">

        <h2>UNICORPTEC</h2>

        <span>Seguridad Privada</span>

    </div>

    <div class="menu">

        <a href="index.php" >

            <i class="fa fa-house"></i>

            <span>Dashboard</span>

        </a>

        <a href="registrar_asistencia.php" class="active">

            <i class="fa fa-qrcode"></i>

            <span>Registrar Asistencia</span>

        </a>

        <a href="mi_historial.php">

            <i class="fa fa-clock-rotate-left"></i>

            <span>Mi Historial</span>

        </a>

        <a href="#">

            <i class="fa fa-user"></i>

            <span>Mi Perfil</span>

        </a>

        <a href="../logout.php">

            <i class="fa fa-right-from-bracket"></i>

            <span>Cerrar Sesión</span>

        </a>

    </div>

</div>
-->
<div class="container">

    <!-- CABECERA -->

    <div class="header">

        <h1>
            Registrar Asistencia
        </h1>

    </div>

    <!-- INFORMACIÓN -->

    <div class="cards">

        <div class="card">

            <h3>Guardia</h3>

            <p>

                <?= $guardia['nombre']; ?>
                <?= $guardia['apellido']; ?>

            </p>

        </div>

        <div class="card">

            <h3>Puesto</h3>

            <p>

                <?= $guardia['nombre_puesto']; ?>

            </p>

        </div>

        <div class="card">

            <h3>Turno</h3>

            <p>

                <?= $guardia['nombre_turno']; ?>

                <br>

                <?= $guardia['hora_inicio']; ?>

                -

                <?= $guardia['hora_fin']; ?>

            </p>

        </div>

    </div>

    <!-- ESCANER -->

    <div class="scanner">

        <center>

            <button
            class="btn-start"
            onclick="iniciarScanner()">

                <i class="fa fa-camera"></i>

                Iniciar Escaneo

            </button>

        </center>

        <div id="reader"></div>

        <div
        id="resultado"
        class="resultado">

            Esperando escaneo...

        </div>
        <div
        id="gpsInfo"
        class="resultado">

            GPS pendiente...

        </div>
        <div id="validacion" class="resultado">

            Esperando validación...

        </div>
    </div>

</div>

<script>

let scannerIniciado = false;
let idPuestoEscaneado = null;

function iniciarScanner(){

    if(scannerIniciado){
        return;
    }

    scannerIniciado = true;

    const html5QrCode =
    new Html5Qrcode("reader");

    html5QrCode.start(

        {
            facingMode:"environment"
        },

        {
            fps:10,
            qrbox:250
        },

        function(decodedText){

            document.getElementById(
                "resultado"
            ).innerHTML =

            "<span class='success'>QR Detectado</span><br><br>" +

            "ID Puesto: <strong>" +

            decodedText +

            "</strong>";
            idPuestoEscaneado = decodedText;
            html5QrCode.stop();

            obtenerGPS();

        },

        function(errorMessage){

        }

    );

}
function obtenerGPS(){

    if(!navigator.geolocation){

        document.getElementById(
            "gpsInfo"
        ).innerHTML =

        "<span class='error'>GPS no soportado por el navegador.</span>";

        return;

    }

    navigator.geolocation.getCurrentPosition(

        function(posicion){

            let latitud =
            posicion.coords.latitude;

            let longitud =
            posicion.coords.longitude;

            let precision =
            posicion.coords.accuracy;

            document.getElementById(
                "gpsInfo"
            ).innerHTML =

            "<span class='gps'>GPS Detectado</span><br><br>" +

            "<strong>Latitud:</strong> " +
            latitud +

            "<br><br>" +

            "<strong>Longitud:</strong> " +
            longitud +

            "<br><br>" +

            "<strong>Precisión:</strong> " +
            precision.toFixed(2) +
            " metros";
            validarDistancia(
            idPuestoEscaneado,
            latitud,
            longitud
            );
        },

        function(error){

            document.getElementById(
                "gpsInfo"
            ).innerHTML =

            "<span class='error'>No fue posible obtener la ubicación.</span>";

        },

        {
            enableHighAccuracy:true,
            timeout:10000,
            maximumAge:0
        }

    );

}
function validarDistancia(
    idPuesto,
    latitud,
    longitud
){

    fetch(

        "validar_distancia.php",

        {

            method:"POST",

            headers:{
                "Content-Type":
                "application/x-www-form-urlencoded"
            },

            body:

            "id_puesto=" + idPuesto +

            "&latitud=" + latitud +

            "&longitud=" + longitud

        }

    )

    .then(response => response.json())

    .then(data => {

        if(data.estado == "ok"){

            document.getElementById(
                "validacion"
            ).innerHTML =

            "<span class='valido'>✓ Dentro del rango permitido</span><br><br>" +

            "Distancia: " +

            data.distancia +

            " metros<br><br>" +

            "<button onclick='registrarAsistencia()' class='btn-start'>Registrar Asistencia</button>";

        }else{

            document.getElementById(
                "validacion"
            ).innerHTML =

            "<span class='invalido'>✗ Fuera del rango permitido</span><br><br>" +

            "Distancia: " +

            data.distancia +

            " metros";

        }
    });

}
function registrarAsistencia(){

    let idGuardia =
    document.getElementById(
        "id_guardia"
    ).value;

    let latitud =
    document.querySelector("#gpsInfo")
    .innerText;

    fetch(

        "registrar_asistencia_db.php",

        {

            method:"POST",

            headers:{
                "Content-Type":
                "application/x-www-form-urlencoded"
            },

            body:

            "id_guardia=" +

            idGuardia

        }

    )

    .then(response => response.text())

    .then(data => {

        alert(data);

        location.reload();

    });

}
</script>

</body>
</html>