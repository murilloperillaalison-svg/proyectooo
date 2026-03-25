<?php
/**
 * verificar_sesion.php
 * Verifica si el usuario tiene una sesión activa
 * Retorna JSON con el estado de la sesión
 */

session_start();

header('Content-Type: application/json; charset=utf-8');

// Verificar si hay sesión activa
if (isset($_SESSION['numDocum']) && isset($_SESSION['correo'])) {

    echo json_encode([
        'success' => true,
        'sesion_activa' => true,
        'usuario' => $_SESSION['NombreCompleto'] ?? 'Usuario',
        'correo'  => $_SESSION['correo'],
        'id'      => $_SESSION['numDocum'],   // ← ID real
        'rol'     => $_SESSION['idCargo'] ?? 'usuario'
    ]);

} else {

    echo json_encode([
        'success' => true,
        'sesion_activa' => false,
        'mensaje' => 'No hay sesión activa'
    ]);
}

exit;
?>