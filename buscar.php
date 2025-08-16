<?php
require_once 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$resultados = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $busqueda = sanitizeInput($_POST['busqueda']);
    
    $stmt = $conn->prepare("SELECT * FROM registros WHERE folio = ? OR curp = ? OR nombre LIKE ?");
    $param = "%$busqueda%";
    $stmt->bind_param("iss", $busqueda, $busqueda, $param);
    $stmt->execute();
    $resultados = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Buscar Registros</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .search-form { margin-bottom: 20px; }
        input[type="text"] { width: 70%; padding: 8px; }
        button { padding: 8px 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .actions a { margin-right: 10px; }
        .logout { float: right; }
    </style>
</head>
<body>
    <div class="container">
        <a href="logout.php" class="logout">Cerrar Sesión</a>
        <h1>Buscar Registros</h1>
        
        <div class="search-form">
            <form method="post">
                <input type="text" name="busqueda" placeholder="Buscar por folio, CURP o nombre" required>
                <button type="submit">Buscar</button>
                <button type="button" onclick="window.location.href='registro.php'">Nuevo Registro</button>
            </form>
        </div>
        
        <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
            <h2>Resultados de la búsqueda</h2>
            
            <?php if (count($resultados) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Nombre</th>
                            <th>CURP</th>
                            <th>Teléfono</th>
                            <th>Fecha Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultados as $registro): ?>
                            <tr>
                                <td><?php echo $registro['folio']; ?></td>
                                <td><?php echo $registro['nombre']; ?></td>
                                <td><?php echo $registro['curp']; ?></td>
                                <td><?php echo $registro['telefono']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($registro['fecha_registro'])); ?></td>
                                <td class="actions">
                                    <a href="acuses/acuse_<?php echo $registro['folio']; ?>.html" target="_blank">Ver Acuse</a>
                                    <a href="editar.php?folio=<?php echo $registro['folio']; ?>">Editar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No se encontraron resultados.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>