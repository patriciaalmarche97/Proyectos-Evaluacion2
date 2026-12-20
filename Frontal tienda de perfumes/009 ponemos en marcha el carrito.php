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
        }

        header p {
            color: white;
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

        .productos {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .producto {
            width: 30%;
            min-width: 220px;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            text-align: center;
        }

        .producto img {
            width: 100%;
            height: 200px;
            object-fit: contain;
        }

        .producto h3 {
            color: #8b6246;
        }

        .producto p {
            line-height: 1.5;
        }

        .precio {
            display: inline-block;
            background-color: #3d302b;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
        }

        footer {
            background-color: #3d302b;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }

        footer p {
            margin: 0;
        }

        @media (max-width: 700px) {
            .producto {
                width: 100%;
            }

            nav ul {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }
        }
        button.precio {
            border: none;
            cursor: pointer;
            font-size: 15px;
        }

        button.precio:hover {
            background-color: #a67c52;
        }   
    </style>

</head>

<body>

    <header>
        <h1>Bienvenido a nuestra Tienda de Perfumes</h1>
        <p>Explora nuestra amplia gama de perfumes y encuentra tu aroma favorito.</p>
    </header>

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

        <section class="productos">

            <?php

            $db = new SQLite3(__DIR__ . '/tienda_perfumes.db');

            $resultado = $db->query("SELECT * FROM productos");

            if (!$resultado) {

                echo "<p>Error en la consulta: " . htmlspecialchars($db->lastErrorMsg()) . "</p>";

            } else {

                $contador = 0;

                while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {

                    $contador++;

                    $nombre = htmlspecialchars($fila['nombre'], ENT_QUOTES, 'UTF-8');
                    $descripcion = htmlspecialchars($fila['descripcion'], ENT_QUOTES, 'UTF-8');
                    $precio = (float)$fila['precio'];
                    $imagen = htmlspecialchars($fila['imagen'], ENT_QUOTES, 'UTF-8');

                    echo '
                    <article class="producto">

                        <img src="imagenes/'.$imagen.'" alt="'.$nombre.'">

                        <h3>'.$nombre.'</h3>

                        <p>'.$descripcion.'</p>

                        <button 
                        class="precio"
                        precio="'.$precio.'"
                        producto="'.$nombre.'"
                        >
                        '.number_format($precio, 2, ',', '.').' € - Añadir al carrito
                        </button>

                    </article>';
                }

                if ($contador == 0) {
                    echo "<p>No hay productos registrados.</p>";
                }
            }

            $db->close();

            ?>

        </section>

    </main>
    <aside>
        <h2>Carrito de Compra</h2>
        
        <div class="cabecera-carrito">
            <h2>🛍 Mi carrito</h2>
            <span class="contador-carrito" id="contador">0</span>
        </div>

        <div id="productos-carrito"></div>

        <div class="total-carrito">
            <span>Total</span>
            <strong id="total">0,00 €</strong>
        </div>

        <button class="finalizar-compra">
            Finalizar compra
        </button>
    </aside>
    <script>
    // Array donde guardaremos los productos del carrito
    let carrito = [];

    // Seleccionamos los elementos HTML que vamos a utilizar
    let botones = document.querySelectorAll("main article button");
    let carritoHTML = document.querySelector("aside");
    let contenedor = document.getElementById("productos-carrito");
    let totalHTML = document.getElementById("total");
    let contadorHTML = document.getElementById("contador");


    // AÑADIR PRODUCTOS AL CARRITO

    botones.forEach(function(boton) {

        boton.addEventListener("click", function() {

            // Recogemos los datos del botón
            let nombre = boton.getAttribute("producto");
            let precio = parseFloat(boton.getAttribute("precio"));

            // Añadimos el producto al array
            carrito.push({
                nombre: nombre,
                precio: precio
            });

            // Actualizamos el carrito
            actualizarCarrito();

        });

    });


    // ACTUALIZAR EL CONTENIDO DEL CARRITO

    function actualizarCarrito() {

        // Vaciamos el contenido anterior
        contenedor.innerHTML = "";

        let total = 0;

        // Recorremos todos los productos del array
        carrito.forEach(function(producto, indice) {

            total += producto.precio;

            // Creamos el contenedor del producto
            let elemento = document.createElement("div");

            // Mostramos nombre y precio
            let nombre = document.createElement("span");
            nombre.textContent = producto.nombre + " - " +
                producto.precio.toLocaleString("es-ES", {
                    style: "currency",
                    currency: "EUR"
                });

            // Creamos el botón para eliminar
            let eliminar = document.createElement("button");
            eliminar.textContent = "Eliminar";

            eliminar.addEventListener("click", function() {

                carrito.splice(indice, 1);

                actualizarCarrito();

            });

            // Introducimos los elementos en el contenedor
            elemento.appendChild(nombre);
            elemento.appendChild(eliminar);

            contenedor.appendChild(elemento);

        });


        // Actualizamos el total
        totalHTML.textContent = total.toLocaleString("es-ES", {
            style: "currency",
            currency: "EUR"
        });

        // Actualizamos el contador
        contadorHTML.textContent = carrito.length;

        // Mostramos u ocultamos el carrito
        if (carrito.length > 0) {
            carritoHTML.classList.add("visible");
        } else {
            carritoHTML.classList.remove("visible");
        }

    }

    </script>

    <footer>
        <p>&copy; 2026 Tienda de Perfumes. Todos los derechos reservados.</p>
    </footer>

</body>
</html>