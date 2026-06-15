<?php

session_start();
require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);
    $confirmar = trim($_POST['confirmar']);
    $rol = $_POST['rol'];

    // VALIDAR CAMPOS

    if (
        empty($nombre) ||
        empty($correo) ||
        empty($password) ||
        empty($confirmar)
    ) {

        $mensaje = "Todos los campos son obligatorios.";

    } elseif ($password != $confirmar) {

        $mensaje = "Las contraseñas no coinciden.";

    } else {

        // ENCRIPTAR CONTRASEÑA

        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        // INSERTAR USUARIO

        $sql = "INSERT INTO usuarios
        (
            nombre,
            correo,
            contraseña,
            estado,
            id_rol
        )
        VALUES
        (
            ?,
            ?,
            ?,
            'Activo',
            ?
        )";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param(
            "sssi",
            $nombre,
            $correo,
            $passwordHash,
            $rol
        );

        if ($stmt->execute()) {

            header("Location: index.php");
            exit();

        } else {

            $mensaje = "Error al registrar usuario.";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Registro - UNICORPTEC</title>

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

            background:#f1f3f6;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;

        }

        .container{

            width:1150px;
            height:870px;
            background:white;
            border-radius:25px;
            overflow:hidden;
            display:flex;
            box-shadow:0 15px 35px rgba(0,0,0,0.15);

        }

        /* ===================== */
        /* PANEL IZQUIERDO */
        /* ===================== */

        .left{

            width:40%;
            background:linear-gradient(180deg,#001F5B,#003B99);
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            color:white;

        }

        .left img{

            width:180px;
            margin-bottom:25px;

        }

        .left h1{

            font-size:50px;
            letter-spacing:2px;
            margin-bottom:10px;

        }

        .left p{

            font-size:28px;
            opacity:0.9;

        }

        /* ===================== */
        /* PANEL DERECHO */
        /* ===================== */

        .right{

            width:60%;
            padding:70px;

        }

        .right h2{

            font-size:55px;
            margin-bottom:15px;
            color:#111;

        }

        .subtitle{

            color:#666;
            margin-bottom:35px;
            font-size:20px;

        }

        .form-group{

            margin-bottom:25px;

        }

        .input-box{

            width:100%;
            height:70px;
            border:1px solid #ccc;
            border-radius:15px;
            padding:0 20px;
            display:flex;
            align-items:center;
            gap:15px;

        }

        .input-box i{

            color:#555;
            font-size:20px;

        }

        .input-box input,
        .input-box select{

            width:100%;
            border:none;
            outline:none;
            font-size:22px;
            background:none;

        }

        .btn{

            width:100%;
            height:70px;
            border:none;
            border-radius:15px;
            background:#003B99;
            color:white;
            font-size:24px;
            cursor:pointer;
            transition:0.3s;

        }

        .btn:hover{

            background:#002c75;

        }

        .footer{

            text-align:center;
            margin-top:25px;
            color:#666;
            font-size:17px;

        }

        .login-link{

            text-align:center;
            margin-top:20px;

        }

        .login-link a{

            color:#003B99;
            text-decoration:none;
            font-weight:bold;

        }

        .mensaje{

            background:#ffe5e5;
            color:#c0392b;
            padding:15px;
            border-radius:10px;
            margin-bottom:20px;

        }

    </style>

</head>

<body>

    <div class="container">

        <!-- PANEL IZQUIERDO -->

        <div class="left">

            <!-- TU LOGO -->
            <img src="images/logo.png" alt="Logo">

            <h1>UNICORPTEC</h1>

            <p>Seguridad Privada</p>

        </div>

        <!-- PANEL DERECHO -->

        <div class="right">

            <h2>Crear Cuenta</h2>

            <p class="subtitle">
                Registre un nuevo usuario en el sistema
            </p>

            <?php if(!empty($mensaje)) : ?>

                <div class="mensaje">
                    <?php echo $mensaje; ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <!-- NOMBRE -->

                <div class="form-group">

                    <div class="input-box">

                        <i class="fa fa-user"></i>

                        <input
                        type="text"
                        name="nombre"
                        placeholder="Nombre completo">

                    </div>

                </div>

                <!-- CORREO -->

                <div class="form-group">

                    <div class="input-box">

                        <i class="fa fa-envelope"></i>

                        <input
                        type="email"
                        name="correo"
                        placeholder="Correo electrónico">

                    </div>

                </div>

                <!-- CONTRASEÑA -->

                <div class="form-group">

                    <div class="input-box">

                        <i class="fa fa-lock"></i>

                        <input
                        type="password"
                        name="password"
                        placeholder="Contraseña">

                    </div>

                </div>

                <!-- CONFIRMAR -->

                <div class="form-group">

                    <div class="input-box">

                        <i class="fa fa-lock"></i>

                        <input
                        type="password"
                        name="confirmar"
                        placeholder="Confirmar contraseña">

                    </div>

                </div>

                <!-- ROL -->

                <div class="form-group">

                    <div class="input-box">

                        <i class="fa fa-user-shield"></i>

                        <select name="rol">

                            <option value="1">
                                Administrador
                            </option>

                            <option value="2">
                                Supervisor
                            </option>

                            <option value="3">
                                Guardia
                            </option>

                        </select>

                    </div>

                </div>

                <!-- BOTON -->

                <button type="submit" class="btn">

                    Registrarse

                </button>

            </form>

            <div class="login-link">

                <a href="index.php">
                    ¿Ya tienes cuenta? Iniciar sesión
                </a>

            </div>

            <div class="footer">

                © 2026 UNICORPTEC S.R.L.

            </div>

        </div>

    </div>

</body>
</html>