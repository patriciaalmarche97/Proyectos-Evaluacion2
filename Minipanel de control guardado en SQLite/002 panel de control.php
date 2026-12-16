<table border=1>
<?php
    $db = new SQLite3('biblioteca.db');
    $peticion = "SELECT * FROM libros";
    $resultado = $db->query($peticion);
    while ($fila = $resultado->fetchArray()) {
        echo "<tr>";
        echo "<td>" . $fila['id'] . "</td>";
        echo "<td>" . $fila['titulo'] . "</td>";
        echo "<td>" . $fila['autor'] . "</td>";
        echo "<td>" . $fila['anio'] . "</td>";
        echo "<td><a href='eliminar.php?id=" . $fila['id'] . "'>Eliminar</a></td>";
        echo "</tr>";
    }

    $db->close();
?>
</table>