<?php

session_start();

/* ================================ */
/* CONEXIÓN */
/* ================================ */

include("conexion.php");

/* ================================ */
/* VALIDAR FORMULARIO */
/* ================================ */

if($_SERVER["REQUEST_METHOD"] == "POST"){

    // RECIBIR DATOS

    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);

    // VALIDAR VACÍOS

    if(empty($correo) || empty($password)){

        echo "
        <script>

            alert('Complete todos los campos');

            window.location='index.php';

        </script>
        ";

        exit();

    }

    /* ================================ */
    /* CONSULTAR USUARIO + ROL */
    /* ================================ */

    $sql = "
    SELECT

        u.*,
        r.nombre_rol

    FROM usuarios u

    INNER JOIN roles r
    ON u.id_rol = r.id_rol

    WHERE u.correo = ?
    AND u.estado = 'Activo'
    ";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param("s", $correo);

    $stmt->execute();

    $resultado = $stmt->get_result();

    /* ================================ */
    /* VALIDAR EXISTENCIA */
    /* ================================ */

    if($resultado->num_rows > 0){

        $usuario = $resultado->fetch_assoc();

        /* ================================ */
        /* VALIDAR CONTRASEÑA */
        /* ================================ */

        if(password_verify(
            $password,
            $usuario['contrasena']
        )){

            /* ================================ */
            /* CREAR SESIÓN */
            /* ================================ */

            $_SESSION['id_usuario']
            = $usuario['id_usuario'];

            $_SESSION['nombre']
            = $usuario['nombre'];

            $_SESSION['correo']
            = $usuario['correo'];

            $_SESSION['rol']
            = $usuario['id_rol'];

            $_SESSION['nombre_rol']
            = $usuario['nombre_rol'];

            /* ================================ */
            /* REDIRECCIÓN SEGÚN ROL */
            /* ================================ */

            switch($usuario['id_rol']){

                case 1:

                    header("Location: dashboard.php");
                    exit();

                case 2:

                    header("Location: supervisor/index.php");
                    exit();

                case 3:

                    header("Location: guardia/index.php");
                    exit();

                default:

                    session_destroy();

                    echo "
                    <script>

                        alert('Rol no válido');

                        window.location='index.php';

                    </script>
                    ";

                    exit();

            }

        }else{

            echo "
            <script>

                alert('Contraseña incorrecta');

                window.location='index.php';

            </script>
            ";

        }

    }else{

        echo "
        <script>

            alert('Usuario no encontrado o inactivo');

            window.location='index.php';

        </script>
        ";

    }

    $stmt->close();

}

/* ================================ */
/* CERRAR CONEXIÓN */
/* ================================ */

$conexion->close();

?>