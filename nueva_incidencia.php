<?php

session_start();

include("conexion.php");

/* ===================================== */
/* GUARDIAS */
/* ===================================== */

$sql_guardias = "
SELECT
    id_guardia,
    nombre,
    apellido
FROM guardias
ORDER BY nombre ASC
";

$guardias = $conexion->query($sql_guardias);

/* ===================================== */
/* GUARDAR */
/* ===================================== */

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $id_guardia = $_POST['id_guardia'];

    $tipo = $_POST['tipo_incidencia'];

    $descripcion = trim($_POST['descripcion']);

    $estado = $_POST['estado'];

    $sql = "

    INSERT INTO incidencias
    (

        id_guardia,
        fecha,
        tipo_incidencia,
        descripcion,
        estado

    )

    VALUES
    (

        ?,
        NOW(),
        ?,
        ?,
        ?

    )

    ";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(

        "isss",

        $id_guardia,

        $tipo,

        $descripcion,

        $estado

    );

    if($stmt->execute()){

        echo "
        <script>

            alert('Incidencia registrada correctamente');

            window.location='incidencias.php';

        </script>
        ";

        exit();

    }

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Nueva Incidencia</title>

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
}

.container{

    max-width:800px;

    margin:40px auto;

    padding:20px;
}

.card{

    background:white;

    padding:30px;

    border-radius:15px;

    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

h1{

    margin-bottom:25px;

    color:#003A8C;
}

.form-group{

    margin-bottom:20px;
}

label{

    display:block;

    margin-bottom:8px;

    font-weight:bold;

    color:#333;
}

select,
textarea{

    width:100%;

    padding:12px;

    border:1px solid #ddd;

    border-radius:10px;

    font-size:15px;
}

textarea{

    resize:none;

    height:120px;
}

.buttons{

    display:flex;

    gap:10px;

    margin-top:25px;
}

.btn{

    padding:12px 20px;

    border:none;

    border-radius:10px;

    cursor:pointer;

    font-size:15px;
}

.btn-save{

    background:#0d6efd;

    color:white;
}

.btn-save:hover{

    background:#0b5ed7;
}

.btn-back{

    background:#6c757d;

    color:white;

    text-decoration:none;

    display:flex;

    align-items:center;
}

.btn-back:hover{

    background:#5a6268;
}

</style>

</head>

<body>

<div class="container">

    <div class="card">

        <h1>

            <i class="fa fa-triangle-exclamation"></i>

            Nueva Incidencia

        </h1>

        <form method="POST">

            <div class="form-group">

                <label>Guardia</label>

                <select
                name="id_guardia"
                required>

                    <option value="">
                        Seleccionar
                    </option>

                    <?php

                    while($g = $guardias->fetch_assoc()){

                    ?>

                    <option
                    value="<?= $g['id_guardia']; ?>">

                        <?= $g['nombre']; ?>
                        <?= $g['apellido']; ?>

                    </option>

                    <?php

                    }

                    ?>

                </select>

            </div>

            <div class="form-group">

                <label>Tipo de Incidencia</label>

                <select
                name="tipo_incidencia"
                required>

                    <option value="Falta">
                        Falta
                    </option>

                    <option value="Tardanza">
                        Tardanza
                    </option>

                    <option value="Observacion">
                        Observación
                    </option>

                </select>

            </div>

            <div class="form-group">

                <label>Descripción</label>

                <textarea
                name="descripcion"
                required></textarea>

            </div>

            <div class="form-group">

                <label>Estado</label>

                <select
                name="estado">

                    <option value="Pendiente">
                        Pendiente
                    </option>

                    <option value="Resuelto">
                        Resuelto
                    </option>

                </select>

            </div>

            <div class="buttons">

                <button
                type="submit"
                class="btn btn-save">

                    Guardar

                </button>

                <a
                href="incidencias.php"
                class="btn btn-back">

                    Volver

                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>