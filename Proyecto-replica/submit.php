<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];

    // Simple validation
    if (!empty($nombre) && !empty($apellidos)) {
        // For demo purposes, this just outputs the values. You can handle them (e.g., save to database or send an email)
        echo "Gracias, $nombre $apellidos. Hemos recibido tu inscripción.";
    } else {
        echo "Por favor, completa todos los campos.";
    }
}
?>
