<?php
session_start();

if (!isset($_SESSION['admin_activo'])) {
    header("Location: login.php");
    exit();
}

require_once 'Conexion.php';

$database = new Conexion();
$db = $database->obtenerConexion();

$filtro = $_GET['filtro'] ?? 'Todos';

try {
    if (!empty($filtro) && $filtro !== 'Todos') {
        $query = "SELECT * FROM solicitudes WHERE servicio = :servicio ORDER BY id DESC";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':servicio', $filtro);
        $stmt->execute();
    } else {
        $query = "SELECT * FROM solicitudes ORDER BY id DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
    }
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $registros = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - InnovaBet</title>
    <link rel="stylesheet" href="../estilos.css">
    <style>
        .container-panel { width: 95%; max-width: 1200px; margin: 20px auto; background-color: #134e5e; border: 2px solid #71b280; padding: 20px; border-radius: 6px; }
        .filter-bar { background-color: #0b1d28; padding: 12px; border: 1px solid #71b280; margin-bottom: 20px; border-radius: 4px; font-size: 14px; text-align: center; }
        .filter-bar a { color: #71b280; text-decoration: none; font-weight: bold; margin: 0 8px; }
        .filter-bar a:hover { text-decoration: underline; color: white; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background-color: #0e3a47; }
        th, td { padding: 10px; text-align: left; border: 1px solid #71b280; font-size: 14px; }
        th { background-color: #11365b; color: #71b280; }
        .badge { background-color: #71b280; color: #0b1d28; padding: 3px 6px; border-radius: 3px; font-weight: bold; font-size: 12px; }
        .nav-admin { background-color: #134e5e; padding: 10px; text-align: center; border-bottom: 2px solid #71b280; }
        .nav-admin a { color: white; text-decoration: none; margin: 0 15px; font-weight: bold; }
        .nav-admin a:hover { color: #ff9800; }
    </style>
</head>
<body>

    <header>
        <div class="header-info">
            <h1>InnovaBet</h1>
            <p>Panel de Control Administrativo</p>
            <p>Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['admin_activo']); ?></strong></p>
        </div>
        <div class="nav-admin">
            <a href="panel.php">Solicitudes</a> | 
            <a href="logout.php" style="color: #ff8a8a;">Cerrar Sesión</a>
        </div>
    </header>

    <div class="container-panel">
        <h2>Solicitudes de Contacto Recibidas</h2>

        <div class="filter-bar">
            <strong>Filtrar por Servicio:</strong> 
            <a href="panel.php?filtro=Todos">Todos</a> | 
            <a href="panel.php?filtro=Web">Desarrollo web</a> | 
            <a href="panel.php?filtro=Mantenimiento">Mantenimiento</a> | 
            <a href="panel.php?filtro=Bases de datos">Bases de datos</a> | 
            <a href="panel.php?filtro=Redes">Redes</a> | 
            <a href="panel.php?filtro=Asesoria">Asesoría</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre Completo</th>
                    <th>Correo Electrónico</th>
                    <th>Teléfono</th>
                    <th>Servicio</th>
                    <th>Mensaje</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($registros)): ?>
                    <?php foreach($registros as $row): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                            <td><a href="mailto:<?php echo htmlspecialchars($row['correo']); ?>" style="color: #a9cce3;"><?php echo htmlspecialchars($row['correo']); ?></a></td>
                            <td><?php echo htmlspecialchars($row['telefono']); ?></td>
                            <td><span class="badge"><?php echo htmlspecialchars($row['servicio']); ?></span></td>
                            <td><?php echo htmlspecialchars($row['mensaje']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: #ffb3b3;">No se encontraron registros en la base de datos para este filtro.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>