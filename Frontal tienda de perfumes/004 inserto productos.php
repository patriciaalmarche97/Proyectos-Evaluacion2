<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda de Perfumes</title>
</head>
<body>

    <h1>Bienvenido a nuestra Tienda de Perfumes</h1>
    <p>Explora nuestra amplia gama de perfumes y encuentra tu aroma favorito.</p>

    <nav>
        <ul>
            <li><a href="productos.php">Productos</a></li>
            <li><a href="categorias.php">Categorías</a></li>
            <li><a href="contacto.php">Contacto</a></li>
            <li><a href="nosotros.php">Nosotros</a></li>
        </ul>
    </nav>
    <main>
        <h2>Nuestros Productos</h2>
        <p>Descubre nuestra selección de los mejores perfumes del mercado.</p>

        <?php

        $db = new SQLite3(__DIR__ . '/tienda_perfumes.db');

        $resultado = $db->query("SELECT * FROM productos");

        while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
            echo "<div class='producto'>";
            echo "<h3>" . htmlspecialchars($fila['nombre']) . "</h3>";
            echo "<p>Precio: " . htmlspecialchars($fila['precio']) . " €</p>";
            echo "<p>" . htmlspecialchars($fila['descripcion']) . "</p>";
            echo "</div>";
        }
        

        $db->close();

        ?>
    </main>

    <footer>
        <p>&copy; 2026 Tienda de Perfumes. Todos los derechos reservados.</p>
    </footer>       
</body>
</html>
