<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda de Perfumes</title>
    <style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #f8f5f0;
        color: #333;
    }
    h1,p{
        text-align: center;
        margin-top: 20px;
        color: #3d302b;
    }

    header {
        background-color: #3d302b;
        color: white;
        text-align: center;
        padding: 30px 20px;
    }

    header h1 {
        margin: 0;
        font-size: 32px;
        letter-spacing: 2px;
        text-align: center;
    }

    nav {
        background-color: #e8ded3;
        padding: 15px;
    }

    nav ul {
        display: flex;
        justify-content: center;
        gap: 30px;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    nav a {
        text-decoration: none;
        color: #3d302b;
        font-weight: bold;
    }

    nav a:hover {
        color: #a67c52;
    }

    main {
        max-width: 1100px;
        margin: 40px auto;
        padding: 20px;
    }

    main h2 {
        text-align: center;
        margin-bottom: 15px;
        color: #3d302b;
    }

    main > p {
        text-align: center;
        margin-bottom: 35px;
    }

    .producto {
        display: inline-block;
        vertical-align: top;
        width: 30%;
        min-height: 180px;
        margin: 1%;
        padding: 20px;
        background-color: white;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    }

    .producto h3 {
        color: #8b6246;
    }

    .producto p {
        line-height: 1.5;
    }

    footer {
        background-color: #3d302b;
        color: white;
        text-align: center;
        padding: 20px;
        margin-top: 40px;
    }

    @media (max-width: 700px) {
        .producto {
            width: 100%;
            margin: 10px 0;
        }

        nav ul {
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
    }
    </style>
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
