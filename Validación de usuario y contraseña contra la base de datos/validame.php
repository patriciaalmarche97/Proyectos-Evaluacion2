<?php

    // Abro la base de datos
    $db = new SQLite3('biblioteca.db');

    // Recupero el usuario y contraseña
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    // Verifico las credenciales
    $peticion = "SELECT * FROM Usuarios WHERE usuario = '$usuario' AND contrasena = '$contrasena'";

    // Ejecuto la consulta
    $resultado = $db->query($peticion);

    // Compruebo si se encontró un usuario con esas credenciales
    if ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
        // Credenciales correctas, redirijo al panel de control
        header("Location: panel_de_control.php");
        exit();
    } else {
        // Credenciales incorrectas, muestro un mensaje de error
        echo "Credenciales incorrectas.";
    }

    // Cierro la conexión
    $db->close();

?>