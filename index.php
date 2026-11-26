<?php
// index.php
session_start();

// Si el usuario ya tiene sesión activa, lo redirigimos a su vista (RBAC básico)
if (isset($_SESSION['id_rol'])) {
    if ($_SESSION['id_rol'] == 1) {
        header("Location: app/views/admin/dashboard.php");
    } else if ($_SESSION['id_rol'] == 2) {
        header("Location: app/views/garzon/mesas.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GastroFlow - Iniciar Sesión</title>
    <!-- Estilos Nativos CSS (Flexbox y variables) -->
    <style>
        :root {
            --primary: #e63946;
            --bg: #f1faee;
            --dark: #1d3557;
            --light: #ffffff;
            --text-color: #333333;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-container {
            background-color: var(--light);
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
        }

        .login-container h1 {
            color: var(--dark);
            text-align: center;
            margin-top: 0;
            margin-bottom: 5px;
        }

        .login-container p {
            color: #666;
            text-align: center;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark);
            font-weight: bold;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 16px;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 5px rgba(230, 57, 70, 0.3);
        }

        .btn-submit {
            width: 100%;
            background-color: var(--primary);
            color: white;
            padding: 14px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-submit:hover {
            background-color: #d62828;
        }

        .alert {
            background-color: #ffcccc;
            color: #d8000c;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <h1>GastroFlow</h1>
        <p>Sistema de Gestión Operativa</p>

        <?php
        // Capturamos y mostramos los errores que envía el LoginController
        if (isset($_GET['error'])) {
            if ($_GET['error'] === 'invalid_credentials') {
                echo '<div class="alert">Correo o contraseña incorrectos.</div>';
            } elseif ($_GET['error'] === 'empty_fields') {
                echo '<div class="alert">Por favor, completa todos los campos.</div>';
            }
        }
        ?>

        <!-- El formulario apunta al controlador que creamos en el paso anterior -->
        <form action="app/controllers/LoginController.php" method="POST">
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" placeholder="Escribe tu correo" required autocomplete="email">
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="********" required autocomplete="current-password">
            </div>
            
            <button type="submit" class="btn-submit">Ingresar al Sistema</button>
        </form>
    </div>

</body>
</html>