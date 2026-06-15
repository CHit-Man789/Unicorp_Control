<?php

include("../conexion.php");

$id_puesto = $_POST['id_puesto'];

$latitud_guardia = $_POST['latitud'];

$longitud_guardia = $_POST['longitud'];

/* ====================== */
/* OBTENER COORDENADAS */
/* ====================== */

$sql = "
SELECT
latitud,
longitud
FROM puestos
WHERE id_puesto = ?
";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "i",
    $id_puesto
);

$stmt->execute();

$resultado = $stmt->get_result();

$puesto = $resultado->fetch_assoc();

$latitud_puesto =
$puesto['latitud'];

$longitud_puesto =
$puesto['longitud'];

/* ====================== */
/* FORMULA HAVERSINE */
/* ====================== */

$radio_tierra = 6371000;

$dLat =
deg2rad(
    $latitud_puesto -
    $latitud_guardia
);

$dLon =
deg2rad(
    $longitud_puesto -
    $longitud_guardia
);

$a =

sin($dLat/2) *
sin($dLat/2)

+

cos(deg2rad($latitud_guardia))

*

cos(deg2rad($latitud_puesto))

*

sin($dLon/2)

*

sin($dLon/2);

$c =

2 *

atan2(
    sqrt($a),
    sqrt(1-$a)
);

$distancia =
$radio_tierra * $c;

/* ====================== */
/* RANGO PERMITIDO */
/* ====================== */

$rango = 100;

/* ====================== */
/* RESPUESTA */
/* ====================== */

echo json_encode(

    [

        "estado" =>

        ($distancia <= $rango)

        ? "ok"

        : "error",

        "distancia" =>

        round(
            $distancia,
            2
        )

    ]

);