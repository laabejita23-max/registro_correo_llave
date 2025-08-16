<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$folio = isset($_GET['folio']) ? intval($_GET['folio']) : 0;
$error = '';
$success = '';

// Obtener registro actual
$stmt = $conn->prepare("SELECT * FROM registros WHERE folio = ?");
$stmt->bind_param("i", $folio);
$stmt->execute();
$registro = $stmt->get_result()->fetch_assoc();

if (!$registro) {
    header("Location: buscar.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = strtoupper(sanitizeInput($_POST['nombre']));
    $curp = strtoupper(sanitizeInput($_POST['curp']));
    $telefono = sanitizeInput($_POST['telefono']);
    $correo = strtolower(sanitizeInput($_POST['correo']));
   
    
    // Validar CURP
    if (strlen($curp) != 18) {
        $error = "La CURP debe tener 18 caracteres";
    } else {
         $correomx = $correo;
        $stmt = $conn->prepare("UPDATE registros SET nombre = ?, curp = ?, telefono = ?, correo = ?, usuario_llavemx = ? WHERE folio = ?");
        $stmt->bind_param("sssssi", $nombre, $curp, $telefono, $correo, $correomx, $folio);
        
        if ($stmt->execute()) {
            $success = "Registro actualizado correctamente";
            // Actualizar variable $registro con los nuevos datos
            $registro['nombre'] = $nombre;
            $registro['curp'] = $curp;
            $registro['telefono'] = $telefono;
            $registro['correo'] = $correo;
            $registro['usuario_llavemx'] = $correomx;
            
            // Regenerar acuse
            $acuse = generarAcuse($registro, $ayuntamiento);
            file_put_contents("acuses/acuse_$folio.html", $acuse);
        } else {
            $error = "Error al actualizar: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Registro</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="tel"], input[type="email"] { 
            width: 100%; padding: 8px; box-sizing: border-box; 
            border: 1px solid #ddd; border-radius: 4px; 
        }
        button { 
            background-color: #4CAF50; color: white; padding: 10px 15px; 
            border: none; border-radius: 4px; cursor: pointer; margin-right: 10px;
        }
        button:hover { background-color: #45a049; }
        .error { color: red; }
        .success { color: green; }
        .logout { float: right; }
    </style>
</head>
<body>
    <div class="container">
        <a href="logout.php" class="logout">Cerrar Sesión</a>
        <h1>Editar Registro #<?php echo $folio; ?></h1>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
            <p><a href="acuses/acuse_<?php echo $folio; ?>.html" target="_blank">Ver Acuse Actualizado</a></p>
        <?php endif; ?>
        
        <form method="post">
            <div class="form-group">
                <label for="nombre">Nombre Completo:</label>
                <input type="text" id="nombre" name="nombre" 
                       value="<?php echo htmlspecialchars($registro['nombre']); ?>" 
                       required oninput="this.value = this.value.toUpperCase()">
            </div>
            
            <div class="form-group">
                <label for="curp">CURP (18 caracteres):</label>
                <input type="text" id="curp" name="curp" 
                       value="<?php echo htmlspecialchars($registro['curp']); ?>" 
                       required maxlength="18" oninput="this.value = this.value.toUpperCase()">
            </div>
            
            <div class="form-group">
                <label for="telefono">Teléfono (10 dígitos):</label>
                <input type="tel" id="telefono" name="telefono" 
                       value="<?php echo htmlspecialchars($registro['telefono']); ?>" 
                       required pattern="[0-9]{10}" title="10 dígitos sin espacios ni guiones">
            </div>
            
            <div class="form-group">
                <label for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" 
                       value="<?php echo htmlspecialchars($registro['correo']); ?>" required>
            </div>
            
            <button type="submit">Guardar Cambios</button>
            <button type="button" onclick="window.location.href='buscar.php'">Cancelar</button>
        </form>
    </div>
</body>
</html>