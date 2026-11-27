<?php
// app/views/admin/usuarios.php
require_once __DIR__ . '/../../config/security.php';
require_once __DIR__ . '/../../config/db.php';

verificarAcceso([1]); // Solo Administrador

$mensaje = '';
$tipoMensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    try {
        if ($accion === 'crear') {
            $nombre   = trim($_POST['nombre']);
            $email    = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'];
            $id_rol   = intval($_POST['id_rol']);

            if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 4) {
                throw new Exception("Completa todos los campos correctamente (contraseña mínimo 4 caracteres).");
            }

            // Verificar que el correo no esté registrado
            $stmtCheck = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE email = ?");
            $stmtCheck->execute([$email]);
            if ($stmtCheck->fetch()) {
                throw new Exception("Ya existe un usuario registrado con ese correo.");
            }

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (id_rol, nombre, email, password_hash, estado) VALUES (?, ?, ?, ?, 1)");
            $stmt->execute([$id_rol, $nombre, $email, $hash]);

            $mensaje = "Usuario '$nombre' creado correctamente.";
            $tipoMensaje = "exito";

        } elseif ($accion === 'actualizar') {
            $id_usuario = intval($_POST['id_usuario']);
            $nombre     = trim($_POST['nombre']);
            $email      = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
            $id_rol     = intval($_POST['id_rol']);
            $nuevaPass  = $_POST['nueva_password'] ?? '';

            if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Nombre o correo inválido.");
            }

            if ($nuevaPass !== '') {
                if (strlen($nuevaPass) < 4) {
                    throw new Exception("La nueva contraseña debe tener al menos 4 caracteres.");
                }
                $hash = password_hash($nuevaPass, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, email = ?, id_rol = ?, password_hash = ? WHERE id_usuario = ?");
                $stmt->execute([$nombre, $email, $id_rol, $hash, $id_usuario]);
            } else {
                $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, email = ?, id_rol = ? WHERE id_usuario = ?");
                $stmt->execute([$nombre, $email, $id_rol, $id_usuario]);
            }

            $mensaje = "Cuenta actualizada correctamente.";
            $tipoMensaje = "exito";

        } elseif ($accion === 'eliminar') {
            $id_usuario = intval($_POST['id_usuario']);

            if ($id_usuario === intval($_SESSION['id_usuario'])) {
                throw new Exception("No puedes eliminar tu propia cuenta activa.");
            }

            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
            $stmt->execute([$id_usuario]);

            $mensaje = "Usuario eliminado correctamente.";
            $tipoMensaje = "exito";
        }
    } catch (PDOException $e) {
        if ($e->getCode() == '23000') {
            $mensaje = "No se puede eliminar este usuario porque tiene comandas o mermas registradas en el historial.";
        } else {
            $mensaje = "Error de base de datos: " . $e->getMessage();
        }
        $tipoMensaje = "error";
    } catch (Exception $e) {
        $mensaje = "Error: " . $e->getMessage();
        $tipoMensaje = "error";
    }
}

$usuarios = $pdo->query("SELECT id_usuario, id_rol, nombre, email FROM usuarios ORDER BY id_rol ASC, nombre ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - GastroFlow</title>
    <style>
        :root { --dark: #1d3557; --primary: #e63946; --success: #2a9d8f; --bg: #f1faee; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: var(--bg); margin: 0; color: var(--dark); }
        .navbar { background: var(--dark); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; background: var(--primary); padding: 8px 14px; border-radius: 6px; font-weight: bold; font-size: 14px; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .card { background: white; border-radius: 10px; padding: 25px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); margin-bottom: 25px; }
        .alerta { padding: 12px 15px; border-radius: 6px; margin-bottom: 20px; font-weight: bold; }
        .alerta.exito { background: #d4edda; color: #155724; }
        .alerta.error { background: #f8d7da; color: #721c24; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; align-items: end; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; }
        input, select { width: 100%; padding: 9px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        .btn-guardar { background: var(--success); color: white; border: none; padding: 10px 16px; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .btn-eliminar { background: var(--primary); color: white; border: none; padding: 7px 12px; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; font-size: 14px; }
        .input-tabla { padding: 6px; font-size: 13px; }
        .acciones { display: flex; gap: 6px; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2 style="margin:0;">GastroFlow - Gestión de Usuarios</h2>
        <a href="dashboard.php">← Volver al Panel</a>
    </div>

    <div class="container">
        <?php if ($mensaje): ?>
            <div class="alerta <?php echo $tipoMensaje; ?>"><?php echo htmlspecialchars($mensaje); ?></div>
        <?php endif; ?>

        <!-- Formulario Crear Usuario -->
        <div class="card">
            <h3 style="margin-top:0;">Registrar Nueva Cuenta</h3>
            <form method="POST" class="form-grid">
                <input type="hidden" name="accion" value="crear">
                <div>
                    <label>Nombre Completo</label>
                    <input type="text" name="nombre" placeholder="Ej: Carlos Lugo" required>
                </div>
                <div>
                    <label>Correo Electrónico</label>
                    <input type="email" name="email" placeholder="clugo@gastroflow.cl" required>
                </div>
                <div>
                    <label>Contraseña</label>
                    <input type="password" name="password" placeholder="Mín. 4 caracteres" required>
                </div>
                <div>
                    <label>Perfil / Rol</label>
                    <select name="id_rol" required>
                        <option value="2">Garzón</option>
                        <option value="1">Administrador</option>
                    </select>
                </div>
                <div>
                    <button type="submit" class="btn-guardar" style="width:100%;">+ Crear Usuario</button>
                </div>
            </form>
        </div>

        <!-- Tabla de Usuarios Existentes -->
        <div class="card">
            <h3 style="margin-top:0;">Cuentas Registradas</h3>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Perfil</th>
                            <th>Nueva Contraseña (opcional)</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u): ?>
                            <tr>
                                <form method="POST">
                                    <input type="hidden" name="accion" value="actualizar">
                                    <input type="hidden" name="id_usuario" value="<?php echo $u['id_usuario']; ?>">
                                    <td><input type="text" name="nombre" value="<?php echo htmlspecialchars($u['nombre']); ?>" class="input-tabla" required></td>
                                    <td><input type="email" name="email" value="<?php echo htmlspecialchars($u['email']); ?>" class="input-tabla" required></td>
                                    <td>
                                        <select name="id_rol" class="input-tabla">
                                            <option value="1" <?php echo $u['id_rol'] == 1 ? 'selected' : ''; ?>>Administrador</option>
                                            <option value="2" <?php echo $u['id_rol'] == 2 ? 'selected' : ''; ?>>Garzón</option>
                                        </select>
                                    </td>
                                    <td><input type="password" name="nueva_password" placeholder="Dejar vacío para no cambiar" class="input-tabla"></td>
                                    <td>
                                        <div class="acciones">
                                            <button type="submit" class="btn-guardar" style="padding:7px 12px; font-size:13px;">Guardar</button>
                                </form>
                                            <?php if ($u['id_usuario'] != $_SESSION['id_usuario']): ?>
                                                <form method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar a <?php echo htmlspecialchars(addslashes($u['nombre'])); ?>?');">
                                                    <input type="hidden" name="accion" value="eliminar">
                                                    <input type="hidden" name="id_usuario" value="<?php echo $u['id_usuario']; ?>">
                                                    <button type="submit" class="btn-eliminar">Eliminar</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>