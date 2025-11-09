<?php
// Configuración inicial
header('Content-Type: text/html; charset=UTF-8');

// Función para sanitizar datos
function sanitizar($dato) {
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

// Función para validar email
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Función para validar teléfono (formato básico)
function validarTelefono($telefono) {
    return preg_match('/^[0-9\-\+\s\(\)]{10,}$/', $telefono);
}

// Función para calcular precio según el paquete
function calcularPrecio($tipo_paquete, $numero_viajeros, $seguro_viaje) {
    $precios = [
        'basico' => 800,
        'estandar' => 1200,
        'premium' => 1800,
        'lujo' => 2500
    ];
    
    $precio_base = $precios[$tipo_paquete] ?? 0;
    $precio_total = $precio_base * $numero_viajeros;
    
    // Agregar seguro si fue seleccionado
    if($seguro_viaje) {
        $precio_total += 150 * $numero_viajeros;
    }
    
    return $precio_total;
}

// Función para obtener nombre del destino
function obtenerNombreDestino($codigo_destino) {
    $destinos = [
        'paris' => 'París, Francia',
        'roma' => 'Roma, Italia',
        'tokio' => 'Tokio, Japón',
        'barcelona' => 'Barcelona, España',
        'nueva_york' => 'Nueva York, USA',
        'galapagos' => 'Galápagos, Ecuador'
    ];
    
    return $destinos[$codigo_destino] ?? 'Destino no especificado';
}

// Función para obtener nombre del paquete
function obtenerNombrePaquete($codigo_paquete) {
    $paquetes = [
        'basico' => 'Básico',
        'estandar' => 'Estándar',
        'premium' => 'Premium',
        'lujo' => 'Lujo'
    ];
    
    return $paquetes[$codigo_paquete] ?? 'Paquete no especificado';
}

// Procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitizar y validar datos del formulario
    $nombre_completo = sanitizar($_POST['nombre_completo'] ?? '');
    $email = sanitizar($_POST['email'] ?? '');
    $telefono = sanitizar($_POST['telefono'] ?? '');
    $cedula = sanitizar($_POST['cedula'] ?? '');
    $fecha_nacimiento = sanitizar($_POST['fecha_nacimiento'] ?? '');
    $ciudad = sanitizar($_POST['ciudad'] ?? '');
    $destino_seleccionado = sanitizar($_POST['destino_seleccionado'] ?? '');
    $fecha_salida = sanitizar($_POST['fecha_salida'] ?? '');
    $numero_viajeros = intval($_POST['numero_viajeros'] ?? 1);
    $tipo_paquete = sanitizar($_POST['tipo_paquete'] ?? '');
    $tipo_viaje = sanitizar($_POST['tipo_viaje'] ?? '');
    $acompanantes = sanitizar($_POST['acompanantes'] ?? '');
    $requerimientos_especiales = sanitizar($_POST['requerimientos_especiales'] ?? '');
    $metodo_pago = sanitizar($_POST['metodo_pago'] ?? '');
    $numero_tarjeta = sanitizar($_POST['numero_tarjeta'] ?? '');
    $seguro_viaje = isset($_POST['seguro_viaje']);
    $newsletter = isset($_POST['newsletter']);
    
    // Validaciones
    $errores = [];
    
    if (empty($nombre_completo)) {
        $errores[] = "El nombre completo es obligatorio.";
    }
    
    if (!validarEmail($email)) {
        $errores[] = "El correo electrónico no es válido.";
    }
    
    if (!validarTelefono($telefono)) {
        $errores[] = "El número de teléfono no es válido.";
    }
    
    if (empty($cedula)) {
        $errores[] = "La cédula de identidad es obligatoria.";
    }
    
    if (empty($destino_seleccionado)) {
        $errores[] = "Debe seleccionar un destino.";
    }
    
    if (empty($fecha_salida)) {
        $errores[] = "La fecha de salida es obligatoria.";
    }
    
    if (empty($tipo_paquete)) {
        $errores[] = "Debe seleccionar un tipo de paquete.";
    }
    
    if (empty($metodo_pago)) {
        $errores[] = "Debe seleccionar un método de pago.";
    }
    
    // Si hay errores, mostrarlos
    if (!empty($errores)) {
        echo "<!DOCTYPE html>
        <html lang='es'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Error en la Reserva - Aventuras Globales</title>
            <style>
                body { 
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
                    background: linear-gradient(135deg, #0077b6, #48cae4);
                    color: white;
                    margin: 0;
                    padding: 0;
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                .error-container {
                    background: rgba(255, 255, 255, 0.1);
                    backdrop-filter: blur(10px);
                    padding: 40px;
                    border-radius: 15px;
                    max-width: 600px;
                    width: 90%;
                    text-align: center;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
                }
                .error-container h1 {
                    color: #ff6b6b;
                    margin-bottom: 20px;
                }
                .error-list {
                    text-align: left;
                    background: rgba(255, 255, 255, 0.1);
                    padding: 20px;
                    border-radius: 10px;
                    margin: 20px 0;
                }
                .error-list ul {
                    list-style: none;
                    padding: 0;
                }
                .error-list li {
                    padding: 8px 0;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
                }
                .error-list li:last-child {
                    border-bottom: none;
                }
                .btn {
                    display: inline-block;
                    padding: 12px 30px;
                    background: white;
                    color: #0077b6;
                    text-decoration: none;
                    border-radius: 50px;
                    font-weight: 600;
                    margin-top: 20px;
                    transition: all 0.3s ease;
                }
                .btn:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
                }
            </style>
        </head>
        <body>
            <div class='error-container'>
                <h1><i class='fas fa-exclamation-triangle'></i> Error en el Formulario</h1>
                <p>Por favor, corrige los siguientes errores:</p>
                <div class='error-list'>
                    <ul>";
                    foreach ($errores as $error) {
                        echo "<li>• $error</li>";
                    }
                    echo "</ul>
                </div>
                <a href='javascript:history.back()' class='btn'>Volver al Formulario</a>
            </div>
        </body>
        </html>";
        exit;
    }
    
    // Calcular precio total
    $precio_total = calcularPrecio($tipo_paquete, $numero_viajeros, $seguro_viaje);
    
    // Guardar en archivo (simulación de base de datos)
    $reserva_data = [
        'fecha_reserva' => date('Y-m-d H:i:s'),
        'nombre_completo' => $nombre_completo,
        'email' => $email,
        'telefono' => $telefono,
        'cedula' => $cedula,
        'fecha_nacimiento' => $fecha_nacimiento,
        'ciudad' => $ciudad,
        'destino' => $destino_seleccionado,
        'fecha_salida' => $fecha_salida,
        'numero_viajeros' => $numero_viajeros,
        'tipo_paquete' => $tipo_paquete,
        'tipo_viaje' => $tipo_viaje,
        'acompanantes' => $acompanantes,
        'requerimientos_especiales' => $requerimientos_especiales,
        'metodo_pago' => $metodo_pago,
        'seguro_viaje' => $seguro_viaje,
        'newsletter' => $newsletter,
        'precio_total' => $precio_total
    ];
    
    // Guardar en archivo JSON
    $archivo_reservas = 'reservas.json';
    $reservas_existentes = [];
    
    if (file_exists($archivo_reservas)) {
        $reservas_existentes = json_decode(file_get_contents($archivo_reservas), true) ?? [];
    }
    
    $reservas_existentes[] = $reserva_data;
    file_put_contents($archivo_reservas, json_encode($reservas_existentes, JSON_PRETTY_PRINT));
    
    // Enviar email de confirmación (simulado)
    $asunto = "Confirmación de Reserva - Aventuras Globales";
    $mensaje_email = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; color: #333; }
            .header { background: linear-gradient(45deg, #0077b6, #48cae4); color: white; padding: 20px; text-align: center; }
            .content { padding: 20px; }
            .reserva-info { background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0; }
            .footer { background: #03045e; color: white; padding: 15px; text-align: center; }
        </style>
    </head>
    <body>
        <div class='header'>
            <h1>¡Gracias por tu reserva en Aventuras Globales!</h1>
        </div>
        <div class='content'>
            <p>Hola <strong>$nombre_completo</strong>,</p>
            <p>Hemos recibido tu solicitud de reserva para el siguiente viaje:</p>
            
            <div class='reserva-info'>
                <h3>Detalles de tu Reserva</h3>
                <p><strong>Destino:</strong> " . obtenerNombreDestino($destino_seleccionado) . "</p>
                <p><strong>Fecha de Salida:</strong> $fecha_salida</p>
                <p><strong>Número de Viajeros:</strong> $numero_viajeros</p>
                <p><strong>Tipo de Paquete:</strong> " . obtenerNombrePaquete($tipo_paquete) . "</p>
                <p><strong>Precio Total:</strong> $$precio_total USD</p>
                <p><strong>Seguro de Viaje:</strong> " . ($seguro_viaje ? "Sí" : "No") . "</p>
            </div>
            
            <p>Nuestro equipo se pondrá en contacto contigo dentro de las próximas 24 horas para confirmar todos los detalles y proceder con el pago.</p>
            
            <p><strong>Próximos pasos:</strong></p>
            <ol>
                <li>Confirmaremos disponibilidad</li>
                <li>Te enviaremos los detalles completos del itinerario</li>
                <li>Coordinaremos el método de pago</li>
                <li>Recibirás toda la documentación de viaje</li>
            </ol>
            
            <p>Si tienes alguna pregunta, no dudes en contactarnos al +593 2 234 5678 o respondiendo a este correo.</p>
        </div>
        <div class='footer'>
            <p>&copy; 2025 Aventuras Globales - Tu Puerta al Mundo</p>
        </div>
    </body>
    </html>
    ";
    
    // En un entorno real, aquí iría el código para enviar el email
    // mail($email, $asunto, $mensaje_email, "Content-type: text/html; charset=utf-8");
    
    // Mostrar página de confirmación
    echo "<!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Reserva Confirmada - Aventuras Globales</title>
        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>
        <style>
            :root {
                --primary-color: #0077b6;
                --secondary-color: #48cae4;
                --accent-color: #00b4d8;
                --dark-color: #03045e;
                --light-color: #f8f9fa;
            }
            
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
                color: white;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            
            .confirmation-container {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                padding: 50px;
                border-radius: 20px;
                max-width: 800px;
                width: 100%;
                text-align: center;
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }
            
            .confirmation-icon {
                font-size: 4rem;
                color: #4CAF50;
                margin-bottom: 20px;
            }
            
            .confirmation-container h1 {
                font-size: 2.5rem;
                margin-bottom: 20px;
                text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            }
            
            .confirmation-container p {
                font-size: 1.1rem;
                margin-bottom: 15px;
                line-height: 1.6;
            }
            
            .reservation-details {
                background: rgba(255, 255, 255, 0.15);
                padding: 25px;
                border-radius: 15px;
                margin: 30px 0;
                text-align: left;
            }
            
            .reservation-details h3 {
                text-align: center;
                margin-bottom: 20px;
                color: var(--accent-color);
            }
            
            .detail-row {
                display: flex;
                justify-content: space-between;
                margin-bottom: 10px;
                padding-bottom: 10px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }
            
            .detail-row:last-child {
                border-bottom: none;
                margin-bottom: 0;
                padding-bottom: 0;
            }
            
            .detail-label {
                font-weight: 600;
            }
            
            .detail-value {
                text-align: right;
            }
            
            .price-total {
                background: rgba(76, 175, 80, 0.3);
                padding: 15px;
                border-radius: 10px;
                margin-top: 15px;
                font-size: 1.3rem;
                font-weight: 700;
                text-align: center;
            }
            
            .btn-group {
                display: flex;
                gap: 15px;
                justify-content: center;
                margin-top: 30px;
                flex-wrap: wrap;
            }
            
            .btn {
                display: inline-block;
                padding: 12px 30px;
                background: white;
                color: var(--primary-color);
                text-decoration: none;
                border-radius: 50px;
                font-weight: 600;
                transition: all 0.3s ease;
                border: none;
                cursor: pointer;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            }
            
            .btn:hover {
                transform: translateY(-3px);
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
            }
            
            .btn-secondary {
                background: transparent;
                border: 2px solid white;
                color: white;
            }
            
            .btn-secondary:hover {
                background: white;
                color: var(--primary-color);
            }
            
            .next-steps {
                margin-top: 30px;
                text-align: left;
            }
            
            .next-steps h3 {
                margin-bottom: 15px;
                text-align: center;
            }
            
            .next-steps ol {
                padding-left: 20px;
            }
            
            .next-steps li {
                margin-bottom: 10px;
            }
            
            @media (max-width: 768px) {
                .confirmation-container {
                    padding: 30px 20px;
                }
                
                .confirmation-container h1 {
                    font-size: 2rem;
                }
                
                .btn-group {
                    flex-direction: column;
                }
                
                .btn {
                    width: 100%;
                }
            }
        </style>
    </head>
    <body>
        <div class='confirmation-container'>
            <div class='confirmation-icon'>
                <i class='fas fa-check-circle'></i>
            </div>
            
            <h1>¡Reserva Confirmada!</h1>
            <p>Gracias <strong>$nombre_completo</strong>, hemos recibido tu solicitud de reserva.</p>
            <p>Te hemos enviado un correo de confirmación a <strong>$email</strong> con todos los detalles.</p>
            
            <div class='reservation-details'>
                <h3>Detalles de tu Viaje</h3>
                
                <div class='detail-row'>
                    <span class='detail-label'>Destino:</span>
                    <span class='detail-value'>" . obtenerNombreDestino($destino_seleccionado) . "</span>
                </div>
                
                <div class='detail-row'>
                    <span class='detail-label'>Fecha de Salida:</span>
                    <span class='detail-value'>$fecha_salida</span>
                </div>
                
                <div class='detail-row'>
                    <span class='detail-label'>Número de Viajeros:</span>
                    <span class='detail-value'>$numero_viajeros</span>
                </div>
                
                <div class='detail-row'>
                    <span class='detail-label'>Tipo de Paquete:</span>
                    <span class='detail-value'>" . obtenerNombrePaquete($tipo_paquete) . "</span>
                </div>
                
                <div class='detail-row'>
                    <span class='detail-label'>Seguro de Viaje:</span>
                    <span class='detail-value'>" . ($seguro_viaje ? "Incluido" : "No incluido") . "</span>
                </div>
                
                <div class='price-total'>
                    Precio Total: $$precio_total USD
                </div>
            </div>
            
            <div class='next-steps'>
                <h3>Próximos Pasos</h3>
                <ol>
                    <li>Nuestro equipo se pondrá en contacto contigo dentro de 24 horas</li>
                    <li>Confirmaremos la disponibilidad y detalles finales</li>
                    <li>Recibirás el itinerario completo por correo</li>
                    <li>Coordinaremos el proceso de pago seguro</li>
                </ol>
            </div>
            
            <div class='btn-group'>
                <a href='index.html' class='btn'><i class='fas fa-home'></i> Volver al Inicio</a>
                <a href='#contacto' class='btn btn-secondary'><i class='fas fa-phone'></i> Contactarnos</a>
            </div>
            
            <p style='margin-top: 30px; font-size: 0.9rem; opacity: 0.8;'>
                ¿Tienes preguntas? Llámanos al +593 2 234 5678
            </p>
        </div>
    </body>
    </html>";
    
} else {
    // Si alguien intenta acceder directamente al archivo sin enviar el formulario
    header("Location: index.html");
    exit;
}
?>