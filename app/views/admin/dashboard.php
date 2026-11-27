<?php
// app/views/admin/dashboard.php
require_once __DIR__ . '/../../config/security.php';
verificarAcceso([1]); // Solo Administrador
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - GastroFlow</title>
    <style>
        :root {
            --primary: #e63946;
            --secondary: #457b9d;
            --dark: #1d3557;
            --light: #f1faee;
            --success: #2a9d8f;
        }
        body { font-family: sans-serif; background: #f8f9fa; margin: 0; padding: 0; color: var(--dark); }
        .navbar { background: var(--dark); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .navbar h1 { margin: 0; font-size: 22px; }
        .btn-logout { background: var(--primary); color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-logout:hover { background: #d90429; }
        
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .welcome-card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .welcome-card h2 { margin-top: 0; color: var(--dark); }
        
        .grid-menu { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
        .card-menu { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-decoration: none; color: inherit; transition: transform 0.2s, box-shadow 0.2s; border-left: 5px solid var(--secondary); display: flex; flex-direction: column; justify-content: space-between; }
        .card-menu:hover { transform: translateY(-3px); box-shadow: 0 6px 12px rgba(0,0,0,0.1); }
        .card-menu.mermas { border-left-color: var(--primary); }
        .card-menu.productos { border-left-color: var(--success); }
        
        .card-menu h3 { margin-top: 0; color: var(--dark); font-size: 18px; }
        .card-menu p { color: #666; font-size: 14px; margin-bottom: 15px; }
        .card-link { font-weight: bold; color: var(--secondary); font-size: 14px; }
        .card-menu.mermas .card-link { color: var(--primary); }
        .card-menu.productos .card-link { color: var(--success); }
    </style>
</head>
<body>

    <div class="navbar">
        <h1>GastroFlow - Panel Administrativo</h1>
        <a href="../../controllers/LogoutController.php" class="btn-logout">Cerrar Sesión</a>
    </div>

    <div class="container">
        <div class="welcome-card">
            <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre'] ?? 'Administrador'); ?></h2>
            <p>Desde este panel principal puedes administrar las operaciones críticas del restaurante, controlar el inventario y auditar las pérdidas.</p>
        </div>

        <div class="grid-menu">
            <!-- Módulo de Mermas -->
            <a href="mermas.php" class="card-menu mermas">
                <div>
                    <h3>Control de Mermas</h3>
                    <p>Registra pérdidas de inventario, platos dañados o productos vencidos con transacciones ACID y auditoría de stock.</p>
                </div>
                <span class="card-link">Gestionar Mermas →</span>
            </a>

            <!-- Catálogo de Productos / Inventario -->
            <a href="productos.php" class="card-menu productos">
                <div>
                    <h3>Catálogo de Productos</h3>
                    <p>Visualiza el inventario actual, agrega nuevos platos o bebidas y actualiza precios y existencias.</p>
                </div>
                <span class="card-link">Ver Inventario →</span>
            </a>

            <!-- Módulo de Reportes / Ventas -->
            <a href="reportes.php" class="card-menu">
                <div>
                    <h3>Reportes y Ventas</h3>
                    <p>Consulta el historial de comandas cerradas, ingresos totales y rendimiento del salón.</p>
                </div>
                <span class="card-link">Ver Reportes →</span>
            </a>
             <!-- Módulo de Gestion de usuarios -->
            <a href="usuarios.php" class="card-menu">
               <div>
                   <h3>Gestión de Usuarios</h3>
                   <p>Administra las cuentas del personal, crea nuevos garzones o administradores y actualiza contraseñas.</p>
               </div>
               <span class="card-link">Gestionar Usuarios →</span>
            </a>
    </div>

</body>
</html>