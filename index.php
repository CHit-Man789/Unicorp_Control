<!-- ========================= -->
<!-- LOGIN - UNICORPTEC S.R.L -->
<!-- HTML + CSS + PHP READY   -->
<!-- ========================= -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UNICORPTEC</title>

    <!-- ICONOS -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body{
            background:#f4f6f9;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .container{
            width:950px;
            height:550px;
            background:#fff;
            border-radius:20px;
            overflow:hidden;
            display:flex;
            box-shadow:0 10px 30px rgba(0,0,0,0.15);
        }

        /* PANEL IZQUIERDO */

        .left{
            width:40%;
            background:linear-gradient(135deg,#001B44,#003A8C);
            color:white;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            padding:40px;
        }

        .logo{
            width:140px;
            margin-bottom:20px;
        }

        .left h1{
            font-size:34px;
            letter-spacing:2px;
            margin-bottom:10px;
        }

        .left p{
            font-size:15px;
            opacity:0.9;
        }

        /* PANEL DERECHO */

        .right{
            width:60%;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:40px;
        }

        .login-box{
            width:100%;
            max-width:380px;
        }

        .login-box h2{
            font-size:32px;
            margin-bottom:10px;
            color:#1a1a1a;
        }

        .login-box span{
            color:#666;
            font-size:14px;
        }

        .input-group{
            margin-top:25px;
            position:relative;
        }

        .input-group input{
            width:100%;
            padding:15px 45px;
            border:1px solid #dcdcdc;
            border-radius:10px;
            outline:none;
            font-size:15px;
            transition:0.3s;
        }

        .input-group input:focus{
            border-color:#003A8C;
            box-shadow:0 0 5px rgba(0,58,140,0.3);
        }

        .input-group i{
            position:absolute;
            left:15px;
            top:17px;
            color:#666;
        }

        .options{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-top:15px;
            font-size:14px;
        }

        .options a{
            text-decoration:none;
            color:#003A8C;
        }

        .btn-login{
            width:100%;
            margin-top:30px;
            padding:15px;
            border:none;
            border-radius:10px;
            background:#003A8C;
            color:white;
            font-size:16px;
            cursor:pointer;
            transition:0.3s;
        }

        .btn-login:hover{
            background:#001B44;
        }

        .footer{
            margin-top:25px;
            text-align:center;
            font-size:13px;
            color:#777;
        }

        /* RESPONSIVE */

        @media(max-width:900px){

            .container{
                flex-direction:column;
                width:95%;
                height:auto;
            }

            .left{
                width:100%;
                padding:30px;
            }

            .right{
                width:100%;
                padding:30px;
            }
        }

    </style>

</head>

<body>

    <div class="container">

        <!-- IZQUIERDA -->

        <div class="left">

            <!-- LOGO -->
            <img src="images/logo.png" alt="Logo" class="logo">

            <h1>UNICORPTEC</h1>

            <p>Seguridad Privada</p>

        </div>

        <!-- DERECHA -->

        <div class="right">

            <div class="login-box">

                <h2>Iniciar Sesión</h2>

                <span>
                    Ingrese sus credenciales para acceder al sistema
                </span>

                <!-- FORMULARIO -->

                <form action="login.php" method="POST">

                    <div class="input-group">
                        <i class="fa fa-envelope"></i>

                        <input type="email"
                        name="correo"
                        placeholder="Correo electrónico"
                        required>
                    </div>

                    <div class="input-group">
                        <i class="fa fa-lock"></i>

                        <input type="password"
                        name="password"
                        placeholder="Contraseña"
                        required>
                    </div>

                    <div class="options">

                        <label>
                            <input type="checkbox">
                            Recordarme
                        </label>

                        <a href="#">
                            ¿Olvidaste tu contraseña?
                        </a>

                    </div>

                    <button type="submit" class="btn-login">
                        Iniciar Sesión
                    </button>

                </form>

                <div class="footer">
                    © 2026 UNICORPTEC S.R.L.
                </div>

            </div>

        </div>

    </div>

</body>
</html>