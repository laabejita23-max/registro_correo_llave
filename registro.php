<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = sanitizeInput($_POST['nombre']);
    $curp = sanitizeInput($_POST['curp']);
    $telefono = sanitizeInput($_POST['telefono']);
    $tiene_correo = isset($_POST['tiene_correo']) ? 1 : 0;
    $correo_proporcionado = isset($_POST['correo_proporcionado']) ? sanitizeInput($_POST['correo_proporcionado']) : '';
    
    // Validar CURP (formato básico)
    if (strlen($curp) != 18) {
        $error = "La CURP debe tener 18 caracteres";
    } else {
        // Generar credenciales
        $credenciales = generarCredenciales($nombre, $curp, $telefono, $tiene_correo, $correo_proporcionado);
        
        // Insertar en base de datos
        $stmt = $conn->prepare("INSERT INTO registros (nombre, curp, telefono, correo, pass_correo, usuario_llavemx, pass_llavemx, tiene_correo, capturista_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssii", 
            strtoupper($nombre),
            strtoupper($curp),
            $telefono,
            $credenciales['correo'],
            $credenciales['pass_correo'],
            $credenciales['usuario_llavemx'],
            $credenciales['pass_llavemx'],
            $tiene_correo,
            $_SESSION['user_id']
        );
        
        if ($stmt->execute()) {
            $folio = $stmt->insert_id;
            $registro = [
                'folio' => $folio,
                'nombre' => strtoupper($nombre),
                'curp' => strtoupper($curp),
                'telefono' => $telefono,
                'correo' => $credenciales['correo'],
                'pass_correo' => $credenciales['pass_correo'],
                'usuario_llavemx' => $credenciales['usuario_llavemx'],
                'pass_llavemx' => $credenciales['pass_llavemx']
            ];
            
            // Generar acuse
            $acuse = generarAcuse($registro, $ayuntamiento);
            file_put_contents("acuses/acuse_$folio.html", $acuse);
            
            // Redireccionar directamente al acuse
            header("Location: acuses/acuse_$folio.html");
            exit();
        } else {
            $error = "Error al registrar: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro de Usuarios</title>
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
        .checkbox-group { margin: 15px 0; }
    </style>
    <script>
        function toggleCorreoField() {
            const tieneCorreo = document.getElementById('tiene_correo').checked;
            document.getElementById('correo-group').style.display = tieneCorreo ? 'block' : 'none';
        }
    </script>
</head>
<body>
    <div class="container">
        <a href="logout.php" class="logout">Cerrar Sesión</a>
        <h1>Registro de Usuarios</h1>
        <p>Bienvenido, <?php echo $_SESSION['nombre_completo']; ?></p>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="post">
            <div class="form-group">
                <label for="nombre">Nombre Completo:</label>
                <input type="text" id="nombre" name="nombre" required 
                       oninput="this.value = this.value.toUpperCase()">
            </div>
            
            <div class="form-group">
                <label for="curp">CURP (18 caracteres):</label>
                <input type="text" id="curp" name="curp" required maxlength="18"
                       oninput="this.value = this.value.toUpperCase()">
            </div>
            
            <div class="form-group">
                <label for="telefono">Teléfono (10 dígitos):</label>
                <input type="tel" id="telefono" name="telefono" required 
                       pattern="[0-9]{10}" title="10 dígitos sin espacios ni guiones">
            </div>
            
            <div class="checkbox-group">
                <label>
                    <input type="checkbox" id="tiene_correo" name="tiene_correo" 
                           onclick="toggleCorreoField()"> El usuario ya tiene correo electrónico
                </label>
            </div>
            
            <div class="form-group" id="correo-group" style="display: none;">
                <label for="correo_proporcionado">Correo Electrónico:</label>
                <input type="email" id="correo_proporcionado" name="correo_proporcionado">
            </div>
            
            <button type="submit">Registrar</button>
            <button type="button" onclick="window.location.href='buscar.php'">Buscar Registros</button>
        </form>
    </div>
    
    <script>
        // Mostrar/ocultar campo de correo al cargar la página según estado del checkbox
        document.addEventListener('DOMContentLoaded', toggleCorreoField);
    </script>
</body>
</html>