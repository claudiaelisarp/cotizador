<?php
session_status() === PHP_SESSION_ACTIVE ?: session_start();
include "config.php";
$_SESSION["usuario_id"] = 0;
$_SESSION["usuario_mail"] = "";
$_SESSION["usuario_nombre"] = "";

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <title><?php echo $titulo_sistema; ?></title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <link rel="icon" type="image/png" href="images/favicon.png">

    <!-- CSS de Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha1/dist/css/bootstrap.min.css">

    <!-- Font Awesome para los íconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <script type="text/javascript"
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

    <?php include   $dir_erp . "/include/header.php" ?>
    <style>
        body {
            background: #ebebeb;
            background-size: cover;
            background-position: center;
        }

        .login_page {
            width: 360px;
            margin: 40px auto 0 auto;
            /* más arriba */
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            color: var(--color_suave);
        }

        .form {
            position: relative;
            z-index: 1;
            background: var(--color_corporativo);
            /* rgba(171, 174, 177, 0.63);*/
            max-width: 360px;
            margin: 0 auto 100px;
            padding: 45px;
            text-align: center;
            border-radius: 6px;
        }

        .form input {
            font-family: "Roboto", sans-serif;
            outline: 1;
            width: 100%;
            border: 0;
            margin: 0 0 15px;
            padding: 15px;
            box-sizing: border-box;
            font-size: 14px;
            border-radius: 2px;
            background-color: #ffffff;
        }

        .form button {
            font-family: "Roboto", sans-serif;
            text-transform: uppercase;
            outline: 0;
            background: #252525;
            width: 100%;
            border: 2;
            border-radius: 4px;
            padding: 15px;
            color: #fff;
            font-size: 14px;
            cursor: pointer;
        }

        .form button:hover,
        .form button:active {
            background: #000000;
        }

        .form .message {
            margin: 15px 0 0;
            color: aliceblue;
            font-size: 16px;
        }

        .form .message a {
            color: #ffffff;
            text-decoration: none;
        }

        .form .register_form {
            display: none;
        }

        .icono_eye {
            margin-top: 8px;
            padding: 8px;
            /* Ajusta el padding para que no sobresalga del campo */
            color: white;
            cursor: pointer;
            border-radius: 50%;
            background-color: rgba(0, 0, 0, 0.4);
            transition: background-color 0.3s, transform 0.3s;
            display: flex;
            align-items: center;
            /* Alinea verticalmente el icono */
            justify-content: center;
            /* Centra el icono */
            height: 100%;
            /* Asegura que el icono tenga la misma altura que el input */
        }

        .icono_eye:hover {
            background-color: rgba(0, 0, 0, 0.6);
            /*transform: scale(1.2); agranda */
        }

        .icono_eye i {
            font-size: 1.2rem;
            /* Ajusta el tamaño del icono para que encaje mejor */
        }

        .logo-centrado {
            display: block;
            margin: 0 auto 15px auto;
            max-width: 150px;
            /* o el tamaño que desees */
            height: auto;
        }
    </style>

</head>

<body>

    <div class="col-md-12">
        <div class="login_page">
            <form method="post" action="usuarios/ingresar.php">
                <div class="form">
                    <div class="message">
                        <!-- Imagen PNG centrada -->
                        <img src="images/logo_short.png" alt="Bienvenido" class="logo-centrado img-fluid">
                        <h1>Bienvenido</h1>
                    </div>
                    <div class="login_form" id="form" method="post">
                        <input type="mail" id="mail" name="mail" placeholder="e-mail" required autofocus>

                        <!-- Campo de contraseña con botón de icono -->
                        <div class="input-group mb-3">
                            <input type="password" id="clave" name="clave" placeholder="Contraseña" class="form-control"
                                required>
                            <span class="icono_eye">
                                <!--input-group-text"> -->
                                <i class="fas fa-eye-slash" id="togglePassword" style="cursor: pointer;"></i>
                            </span>
                        </div>

                        <button id="ingresar">Ingresar</button>
                        <p class="message">
                            <a href="usuarios/restablecer.php">Recuperar Contraseña</a>
                        </p>
                        <div class="message" id="error">
                            <?php
                            if (isset($_SESSION['error'])) {
                                echo $_SESSION["error"];
                            }
                            ?>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Script para alternar la visibilidad de la contraseña -->
    <script type="text/javascript">
        document.getElementById('togglePassword').addEventListener('click', function() {
            var passwordField = document.getElementById('clave');
            var icon = document.getElementById('togglePassword');

            // Alternar entre password y text
            /*  if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
              } else {
                passwordField.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
              }*/

            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                passwordField.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }

        });
    </script>

    <!-- Validación de email -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#ingresar').click(function() {
                if ($("#mail").val().indexOf('@', 0) == -1 || $("#mail").val().indexOf('.', 0) == -1) {
                    $('#error').html('Debe ingresar un mail válido');
                    return false;
                }
                $('#error').html('');
            });
        });
    </script>

</body>

</html>