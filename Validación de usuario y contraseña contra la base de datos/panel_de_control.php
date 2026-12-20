<?php
if(isset($_GET['operacion']) && $_GET['operacion'] == "eliminar" && isset($_GET['id'])) {
    $db = new SQLite3(__DIR__ . '/biblioteca.db', SQLITE3_OPEN_READWRITE);
    $id = intval($_GET['id']);
    $db->exec("DELETE FROM Libros WHERE id = $id");
    $db->close();
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

// Compruebo si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Recojo los datos del formulario
    $titulo = $_POST['titulo'];
    $autor = $_POST['autor'];
    $categoria = $_POST['categoria'];
    $anio = $_POST['anio'];
    $disponible = $_POST['disponible'];

    // Abro la base de datos
    $db = new SQLite3(__DIR__ . '/biblioteca.db', SQLITE3_OPEN_READWRITE);

    // Preparo la consulta para insertar el libro
    $peticion = $db->prepare("INSERT INTO Libros (titulo, autor, categoria, anio, disponible) 
                              VALUES (:titulo, :autor, :categoria, :anio, :disponible)");

    // Asocio los datos a la consulta
    $peticion->bindValue(':titulo', $titulo, SQLITE3_TEXT);
    $peticion->bindValue(':autor', $autor, SQLITE3_TEXT);
    $peticion->bindValue(':categoria', $categoria, SQLITE3_TEXT);
    $peticion->bindValue(':anio', $anio, SQLITE3_INTEGER);
    $peticion->bindValue(':disponible', $disponible, SQLITE3_INTEGER);

    // Ejecuto la consulta
    $resultado = $peticion->execute();

    if ($resultado) {
        echo "Libro guardado correctamente.";
    } else {
        echo "Error al guardar el libro: " . $db->lastErrorMsg();
    }

    // Cierro la conexión
    $db->close();

}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca</title>

       <style>
        body {
            font-family: Arial, sans-serif,courier, monospace;
            background-color: #F4F6F9;
            margin: 0;
            padding: 20px;
            h1 {
                text-align: center;
                color: #1F2937;
                margin-bottom: 20px;
                font-size: 3em;
                font-weight: bold;
                font-family: 'Courier New', Courier, monospace;
                font-style: italic;
                text-decoration: underline;
                padding: 10px;

            }
            h2 {
                color: #1F2937;
                margin-bottom: 10px;
                font-size: 1.5em;
                font-weight: bold;
                font-family: 'Courier New', Courier, monospace;
                padding: 5px;

            }
        }
        form {
            margin-bottom: 30px;
            display: flex;
            flex-direction: column;
            margin-top: 20px;
            label {
                margin-bottom: 5px;
                font-weight: bold;
                padding: 5px;
            }
            input, select {
                margin-bottom: 10px;
                padding: 8px;
                border: 1px solid #ccc;
                border-radius: 4px;
                padding: 5px;
            }
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            tr:nth-child(even) {
                background-color: #FFFFFF;
            }
        }

        th, td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #050505;
        }

        th {
            background-color: #164E63;
            margin-bottom: 10px;
            color: #FFFFFF;
        }

        a {
            color: #DC2626;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <h1>Biblioteca</h1>

    <h2>Añadir un libro</h2>

    <form action="?" method="POST">

        <label>Título:</label>
        <input type="text" name="titulo" required>

        <label>Autor:</label>
        <input type="text" name="autor" required>

        <label>Categoría:</label>
        <input type="text" name="categoria" required>

        <label>Año:</label>
        <input type="number" name="anio" required>

        <label>Disponibilidad:</label>
        <select name="disponible" required>
            <option value="1">Sí</option>
            <option value="0">No</option>
        </select>

        <input type="submit" value="Guardar libro">

    </form>


    <table border="1">

        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Categoría</th>
                <th>Año</th>
                <th>Disponibilidad</th>
                <th>Eliminar</th>
            </tr>
        </thead>

        <tbody>

            <?php

                // Abro la base de datos
                $db = new SQLite3(__DIR__ . '/biblioteca.db');

                // Recupero todos los libros
                $peticion = "SELECT * FROM Libros";

                // Ejecuto la consulta
                $resultado = $db->query($peticion);

                // Recorro los libros
                while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {

                    echo "<tr>";
                    echo "<td>" . $fila['id'] . "</td>";
                    echo "<td>" . htmlspecialchars($fila['titulo']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['autor']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['categoria']) . "</td>";
                    echo "<td>" . $fila['anio'] . "</td>";
                    echo "<td>" . ($fila['disponible'] ? 'Sí' : 'No') . "</td>";
                    echo "<td><a href='?operacion=eliminar&id=" . $fila['id'] . "'>Eliminar</a></td>";
                    echo "</tr>";

                }

                // Cierro la conexión
                $db->close();

            ?>

        </tbody>

    </table>

</body>