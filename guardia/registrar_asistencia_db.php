<?php

include("../conexion.php");

$id_guardia = $_POST['id_guardia'];

$fecha = date("Y-m-d");

$hora_actual = date("H:i:s");

/* ========================= */
/* VERIFICAR ASISTENCIA HOY */
/* ========================= */

$sql = "
SELECT *
FROM asistencias
WHERE id_guardia = ?
AND fecha = ?
";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "is",
    $id_guardia,
    $fecha
);

$stmt->execute();

$resultado = $stmt->get_result();

/* ========================= */
/* NO EXISTE = ENTRADA */
/* ========================= */

if($resultado->num_rows == 0){

    $sql = "
    INSERT INTO asistencias
    (
        id_guardia,
        fecha,
        hora_entrada,
        tipo_registro,
        estado
    )
    VALUES
    (
        ?,
        ?,
        ?,
        'QR',
        'Presente'
    )
    ";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "iss",
        $id_guardia,
        $fecha,
        $hora_actual
    );

    $stmt->execute();

    echo "✓ Entrada registrada correctamente";

    exit();

}

/* ========================= */
/* EXISTE */
/* ========================= */

$asistencia =
$resultado->fetch_assoc();

/* ========================= */
/* REGISTRAR SALIDA */
/* ========================= */

if(empty($asistencia['hora_salida'])){

    $sql = "
    UPDATE asistencias
    SET hora_salida = ?
    WHERE id_asistencia = ?
    ";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "si",
        $hora_actual,
        $asistencia['id_asistencia']
    );

    $stmt->execute();

    echo "✓ Salida registrada correctamente";

    exit();

}

/* ========================= */
/* YA COMPLETO */
/* ========================= */

echo "⚠ Ya registró entrada y salida hoy";