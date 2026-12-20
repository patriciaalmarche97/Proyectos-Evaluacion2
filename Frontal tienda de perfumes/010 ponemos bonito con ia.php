<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tienda de Perfumes</title>

    <style>

        /* CONFIGURACIÓN GENERAL */

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Georgia, serif;
            background-color: #f7f4ef;
            color: #302923;
        }

        /* CABECERA */

        header {
            background-color: #211b19;
            color: #f5ead8;
            text-align: center;
            padding: 55px 20px;
        }

        header h1 {
            margin: 0;
            font-size: 38px;
            font-weight: normal;
            letter-spacing: 4px;
            text-transform: uppercase;
        }

        header p {
            color: #d3c2a5;
            font-size: 15px;
            letter-spacing: 1px;
            margin-top: 15px;
        }

        /* MENÚ DE NAVEGACIÓN */

        nav {
            background-color: #e9dfd1;
            padding: 18px;
            border-bottom: 1px solid #d5c5ae;
        }

        nav ul {
            display: flex;
            justify-content: center;
            gap: 45px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        nav a {
            text-decoration: none;
            color: #302923;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: color 0.3s;
        }

        nav a:hover {
            color: #a77b42;
        }

        /* CONTENIDO PRINCIPAL */

        main {
            max-width: 1200px;
            margin: 55px auto;
            padding: 20px;
        }

        main h2 {
            text-align: center;
            color: #302923;
            font-size: 30px;
            font-weight: normal;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        main > p {
            text-align: center;
            color: #817568;
            margin-bottom: 45px;
            font-size: 15px;
        }

        /* DISTRIBUCIÓN DE PRODUCTOS */

        .productos {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 30px;
        }

        /* TARJETAS DE PRODUCTOS */

        .producto {
            background-color: #fff;
            padding: 25px;
            text-align: center;
            border: 1px solid #eee6dc;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .producto:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(48, 41, 35, 0.12);
        }

        .producto img {
            width: 100%;
            height: 220px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        .producto h3 {
            color: #8b6945;
            font-size: 19px;
            font-weight: normal;
            letter-spacing: 1px;
        }

        .producto p {
            color: #817568;
            font-family: Arial, sans-serif;
            font-size: 13px;
            line-height: 1.6;
            min-height: 60px;
        }

        /* BOTÓN DE COMPRA */

        button.precio {
            display: inline-block;
            background-color: #302923;
            color: #f5ead8;
            padding: 13px 18px;
            border: 1px solid #302923;
            cursor: pointer;
            font-size: 13px;
            letter-spacing: 0.5px;
            transition: background-color 0.3s, color 0.3s;
        }

        button.precio:hover {
            background-color: #a77b42;
            border-color: #a77b42;
            color: white;
        }

        /* CARRITO LATERAL */

        aside {
            position: fixed;
            top: 0;
            right: 0;
            width: 380px;
            max-width: 100%;
            height: 100vh;
            background-color: #fffdf9;
            padding: 25px;
            box-shadow: -5px 0 25px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            overflow-y: auto;
            transform: translateX(110%);
            transition: transform 0.4s ease;
        }

        aside.visible {
            transform: translateX(0);
        }

        /* CABECERA DEL CARRITO */

        .cabecera-carrito {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e5d8c6;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .cabecera-carrito h2 {
            color: #302923;
            font-size: 21px;
            font-weight: normal;
            letter-spacing: 1px;
        }

        .contador-carrito {
            background-color: #a77b42;
            color: white;
            padding: 7px 12px;
            border-radius: 50%;
            font-family: Arial, sans-serif;
            font-size: 13px;
        }

        /* PRODUCTOS DEL CARRITO */

        #productos-carrito > div {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 15px 0;
            border-bottom: 1px solid #eee6dc;
            font-family: Arial, sans-serif;
            font-size: 13px;
        }

        #productos-carrito button {
            background-color: transparent;
            border: none;
            color: #a34c43;
            cursor: pointer;
            font-size: 12px;
        }

        #productos-carrito button:hover {
            text-decoration: underline;
        }

        /* TOTAL DEL CARRITO */

        .total-carrito {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 0;
            margin-top: 10px;
            border-top: 1px solid #e5d8c6;
            font-size: 17px;
        }

        .total-carrito strong {
            color: #8b6945;
            font-size: 20px;
        }

        /* BOTÓN FINALIZAR COMPRA */

        .finalizar-compra {
            width: 100%;
            padding: 15px;
            background-color: #302923;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 14px;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: background-color 0.3s;
        }

        .finalizar-compra:hover {
            background-color: #a77b42;
        }

        /* PIE DE PÁGINA */

        footer {
            background-color: #211b19;
            color: #d3c2a5;
            text-align: center;
            padding: 25px;
            margin-top: 60px;
            font-size: 13px;
            letter-spacing: 1px;
        }

        /* DISEÑO PARA MÓVILES */

        @media (max-width: 700px) {

            header h1 {
                font-size: 26px;
            }

            nav ul {
                flex-direction: column;
                align-items: center;
                gap: 18px;
            }

            .productos {
                grid-template-columns: 1fr;
            }

            aside {
                width: 100%;
            }

        }

    </style>

</head>

<body>

    <!-- CABECERA -->

    <header>
        <h1>Bienvenido a nuestra Tienda de Perfumes</h1>
        <p>Explora nuestra amplia gama de perfumes y encuentra tu aroma favorito.</p>
    </header>

    <!-- MENÚ -->

    <nav>
        <ul>
            <li><a href="productos.php">Productos</a></li>
            <li><a href="categorias.php">Categorías</a></li>
            <li><a href="contacto.php">Contacto</a></li>
            <li><a href="nosotros.php">Nosotros</a></li>
        </ul>
    </nav>

    <!-- CONTENIDO PRINCIPAL -->

    <main>

        <h2>Nuestros Productos</h2>

        <p>Descubre nuestra selección de los mejores perfumes del mercado.</p>

        <section class="productos">

            <?php

                // Conexión con la base de datos SQLite
                $db = new SQLite3(__DIR__ . '/tienda_perfumes.db');

                // Consulta para obtener todos los productos
                $resultado = $db->query("SELECT * FROM productos");

                if (!$resultado) {

                    echo "<p>Error en la consulta: " . htmlspecialchars($db->lastErrorMsg()) . "</p>";

                } else {

                    $contador = 0;

                    // Recorremos los productos de la base de datos
                    while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {

                        $contador++;

                        // Recogemos los datos de cada producto
                        $nombre = htmlspecialchars($fila['nombre'], ENT_QUOTES, 'UTF-8');
                        $descripcion = htmlspecialchars($fila['descripcion'], ENT_QUOTES, 'UTF-8');
                        $precio = (float)$fila['precio'];
                        $imagen = htmlspecialchars($fila['imagen'], ENT_QUOTES, 'UTF-8');

                        // Mostramos cada producto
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

                    // Comprobamos si existen productos
                    if ($contador == 0) {
                        echo "<p>No hay productos registrados.</p>";
                    }

                }

                // Cerramos la conexión
                $db->close();

            ?>

        </section>

    </main>

    <!-- CARRITO DE COMPRA -->

    <aside>

        <div class="cabecera-carrito">

            <h2>Mi carrito</h2>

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


    <!-- JAVASCRIPT DEL CARRITO -->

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

                    // Eliminamos el producto seleccionado
                    carrito.splice(indice, 1);

                    // Actualizamos el carrito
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


    <!-- PIE DE PÁGINA -->

    <footer>
        <p>&copy; 2026 Tienda de Perfumes. Todos los derechos reservados.</p>
    </footer>

</body>

</html>
