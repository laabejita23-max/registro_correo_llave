<?php
function generarAcuse($registro, $ayuntamiento) {
    // Forzar encoding UTF-8 para todos los datos
    $registro = array_map('utf8_encode', $registro);
    $ayuntamiento = array_map('utf8_encode', $ayuntamiento);
    
    $fecha = utf8_encode(date('d/m/Y H:i:s'));
    $logo_path = "logo_ayuntamiento.png"; // Asegúrate que el logo está en la misma carpeta que el acuse
    
    $html = "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
    <meta charset='UTF-8'>
        <title>Acuse de Registro</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            .header { text-align: center; margin-bottom: 20px; }
            .logo { max-width: 150px; }
            .acuse { border: 2px solid #000; padding: 20px; margin-top: 20px; }
            .datos { margin-top: 15px; }
            .credenciales { background-color: #f5f5f5; padding: 15px; margin: 15px 0; }
            .footer { margin-top: 30px; font-size: 12px; text-align: center; }
            .folio { float: right; font-weight: bold; }
            .botones { margin-top: 20px; text-align: center; }
            .botones button { margin: 0 10px; padding: 8px 15px; cursor: pointer; }
             /* Estilos para impresión */
        @media print {
            /* Eliminar márgenes y encabezados/pies de página */
            @page { margin: 0; size: auto; }
            body { margin: 1.6cm; }
            
            /* Ocultar elementos no deseados */
            .no-print, .print-footer, .botones { 
                display: none !important; 
            }
            
            /* Evitar saltos de página dentro del acuse */
            .acuse { page-break-inside: avoid; }
        }
        </style>
        <script>
            function imprimirAcuse() {
                window.print();
            }
        </script>
    </head>
    <body>
        <div class='header'>
            <img src='logo_ayuntamiento.png' class='logo' alt='Logo Ayuntamiento'>
            <h2>{$ayuntamiento['nombre']}</h2>
        </div>
        
        <div class='acuse'>
            <div class='folio'>Folio: {$registro['folio']}</div>
            <h3>Acuse de Registro de Credenciales Digitales</h3>
            
            <div class='datos'>
                <p><strong>Nombre:</strong> {$registro['nombre']}</p>
                <p><strong>CURP:</strong> {$registro['curp']}</p>
                <p><strong>Teléfono:</strong> {$registro['telefono']}</p>
                <p><strong>Fecha de Registro:</strong> {$fecha}</p>
            </div>
            
            <div class='credenciales'>
                <h4>Credenciales de Correo Electrónico</h4>
                <p><strong>Correo:</strong> {$registro['correo']}</p>
                <p><strong>Contraseña:</strong> {$registro['pass_correo']}</p>
                
                <h4>Credenciales LlaveMX</h4>
                <p><strong>Usuario:</strong> {$registro['usuario_llavemx']}</p>
                <p><strong>Contraseña:</strong> {$registro['pass_llavemx']}</p>
            </div>
            
            <div class='botones'>
                <button onclick='imprimirAcuse()'>Imprimir Acuse</button>
                <button onclick='window.location.href=\"../registro.php\"'>Nuevo Registro</button>
                <button onclick='window.location.href=\"../editar.php?folio={$registro['folio']}\"'>Editar Registro</button>
            </div>
            
            <div class='footer'>
                <p>En caso de perder este acuse, puede solicitar una reimpresion presentando su INE</p>
                <p>{$ayuntamiento['direccion']} | {$ayuntamiento['telefono']}</p>
                <p>{$ayuntamiento['horario']}</p>
                
            </div>
        </div>
        <!-- Este div contendría la URL que no quieres mostrar -->
    <div class='print-footer' style='display:none;'>
        localhost/registro/acuses/acuse_{$registro['folio']}.html
    </div>
    </body>
    </html>";

    return $html;
}

function generarCredenciales($nombre, $curp, $telefono, $tiene_correo, $correo_proporcionado = '') {
    $nombre = strtoupper($nombre);
    $curp = strtoupper($curp);
    
    // Extraer primer nombre y primera letra del primer apellido
    $partes_nombre = explode(' ', $nombre);
    $primer_nombre = strtolower($partes_nombre[0]);
    $inicial_apellido = isset($partes_nombre[1]) ? strtolower(substr($partes_nombre[1], 0, 1)) : '';
    
    // Extraer los primeros 6 números de toda la CURP
    preg_match_all('/\d/', $curp, $matches);
    $numeros_curp = implode('', array_slice($matches[0], 0, 6));
    
    // Si no hay suficientes números, completar con ceros
    if (strlen($numeros_curp) < 6) {
        $numeros_curp = str_pad($numeros_curp, 6, '0', STR_PAD_RIGHT);
    }
    
    // Generar correo
    if ($tiene_correo && !empty($correo_proporcionado)) {
        $correo = $correo_proporcionado;
        $pass_correo = 'USUARIO_PROPORCIONO_SU_PROPIA_CONTRASEÑA';
    } else {
        $correo = $primer_nombre . $inicial_apellido . $numeros_curp . '@gmail.com';
    }
    
    // Generar contraseña (primeras 4 letras CURP + _ + primeros 6 números teléfono)
   // $numeros_telefono = preg_replace('/[^0-9]/', '', $telefono);
    $pass_generica = substr($curp, 0, 4) . '_' . substr($numeros_curp, 0, 6);
    
    return [
        'correo' => strtolower($correo),
        'pass_correo' => $tiene_correo ? 'DIFINIDO_POR_EL_USUARIO' : $pass_generica,
        'usuario_llavemx' => strtolower($correo),
        'pass_llavemx' => $pass_generica
    ];
}
?>