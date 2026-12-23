<?php

if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] == 0) {

    // Guarda la imagen en la carpeta subidas
    move_uploaded_file(
        $_FILES['archivo']['tmp_name'],
        'subidas/' . $_FILES['archivo']['name']
    );

    // Conecta con la base de datos
    $db = new SQLite3('fototeca.db');

    // Ejecuta una instrucción SQL
    $db->exec("
        INSERT INTO fotos VALUES(
            NULL,
            '".$_POST['nombre_foto']."',
            '".$_POST['titulo_foto']."',
            '".$_POST['tamaño_foto']."',
            '".$_POST['categoria']."'
        );
    ");

    // Comprueba si se ha guardado correctamente
    if ($db->changes() > 0) {
        echo "Fotografía guardada correctamente.";
    } else {
        echo "Error al guardar: " . $db->lastErrorMsg();
    }

    // Cierra la conexión con la base de datos
    $db->close();
}

?>

<!doctype html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mi Fototeca</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 38px 24px 60px;
    background: #f2eee4;
    color: #343e55;
    font-family: Georgia, "Times New Roman", serif;
    background-image:
        radial-gradient(rgba(90, 75, 58, 0.07) 0.7px, transparent 0.7px);
    background-size: 7px 7px;
}

/* Cabecera clásica */
header {
    max-width: 1280px;
    margin: 0 auto 55px;
    padding: 38px 28px 30px;
    text-align: center;
    background: #faf7ef;
    border: 1px solid #c9bba5;
    outline: 1px solid #a9a08e;
    outline-offset: 5px;
    box-shadow: 0 8px 22px rgba(57, 53, 45, 0.08);
}

header::before {
    content: "ARCHIVO FOTOGRÁFICO";
    display: block;
    margin-bottom: 9px;
    color: #34445f;
    font-size: clamp(27px, 4vw, 42px);
    font-weight: normal;
    letter-spacing: 5px;
}

header::after {
    content: "Una colección de recuerdos";
    display: block;
    margin: 0 0 28px;
    color: #a65f4c;
    font-size: 14px;
    font-style: italic;
    letter-spacing: 1.5px;
}

/* Formulario */
form {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 11px;
    max-width: 1100px;
    margin: auto;
}

input[type="file"],
input[type="text"],
select {
    flex: 1;
    min-width: 155px;
    padding: 12px 13px;
    color: #39445b;
    font-family: Arial, sans-serif;
    font-size: 13px;
    background: #fffdf8;
    border: 1px solid #c9c0b1;
    border-radius: 0;
}

input[type="file"] {
    cursor: pointer;
}

input[type="file"]::file-selector-button {
    padding: 8px 10px;
    margin-right: 8px;
    color: #34445f;
    background: #e9e5da;
    border: 1px solid #b8ad9b;
    cursor: pointer;
}

input[type="text"]:focus,
select:focus {
    outline: 2px solid #b87560;
    outline-offset: 1px;
}

input[type="submit"] {
    padding: 13px 20px;
    color: #fffaf1;
    background: #a65f4c;
    border: 1px solid #874b3d;
    border-radius: 0;
    font-family: Georgia, "Times New Roman", serif;
    font-size: 13px;
    letter-spacing: 0.5px;
    cursor: pointer;
    transition: background 0.2s;
}

input[type="submit"]:hover {
    background: #874b3d;
}

/* Galería */
main {
    max-width: 1280px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(245px, 1fr));
    gap: 42px 36px;
    align-items: start;
}

/* Cada fotografía se presenta como un sello postal */
main article {
    position: relative;
    min-width: 0;
    padding: 15px;
    text-align: center;
    background: #e9e1d2;
    border: 7px dotted #a65f4c;
    outline: 1px solid #a65f4c;
    outline-offset: 4px;
    box-shadow: 0 5px 13px rgba(55, 53, 46, 0.12);
    transition: transform 0.25s, box-shadow 0.25s;
}

/* Marco interior impreso */
main article::before {
    content: "✦  POSTAL  ✦";
    display: block;
    margin: 0 0 11px;
    padding: 5px 4px;
    color: #34445f;
    border: 1px solid #b7a995;
    font-size: 10px;
    letter-spacing: 3px;
}

/* Marco de la fotografía */
main img {
    display: block;
    width: 100%;
    aspect-ratio: 1 / 1;
    height: auto;
    margin: 0 auto;
    padding: 7px;
    object-fit: cover;
    object-position: center center;
    background: #faf7ef;
    border: 1px solid #b9aa96;
    outline: 1px solid #d0c3b0;
    outline-offset: -4px;
    cursor: zoom-in;
    filter: saturate(0.88);
    transition: filter 0.25s;
}

main article:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 20px rgba(55, 53, 46, 0.17);
}

main article:hover img {
    filter: saturate(1);
}

main article p {
    margin: 10px 0 4px;
    color: #4a5260;
    font-size: 13px;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

main article p:first-of-type {
    margin-top: 13px;
    color: #34445f;
    font-size: 17px;
    font-weight: bold;
}

main article p:last-of-type {
    display: inline-block;
    margin: 8px 0 2px;
    padding: 5px 12px;
    color: #a65f4c;
    border-top: 1px solid #bda996;
    border-bottom: 1px solid #bda996;
    font-size: 10px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

/* Visor de fotografía ampliada */
aside {
    position: fixed;
    inset: 0;
    width: 100%;
    height: 100%;
    padding: 30px;
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 1000;
    cursor: zoom-out;
    background: rgba(36, 43, 57, 0.91);
}

aside div {
    display: flex;
    justify-content: center;
    align-items: center;
    max-width: 90vw;
    max-height: 90vh;
    padding: 14px;
    background: #eee7d9;
    border: 8px dotted #a65f4c;
    outline: 1px solid #d6c6ad;
    outline-offset: 4px;
    box-shadow: 0 16px 45px rgba(0, 0, 0, 0.35);
    animation: aparecer 0.25s ease;
}

aside div img {
    display: block;
    width: auto;
    height: auto;
    max-width: calc(90vw - 55px);
    max-height: calc(90vh - 55px);
    object-fit: contain;
}

aside::after {
    content: "×";
    position: absolute;
    top: 16px;
    right: 28px;
    color: #f7f2e8;
    font-family: Arial, sans-serif;
    font-size: 43px;
    cursor: pointer;
}

@keyframes aparecer {
    from {
        opacity: 0;
        transform: scale(0.94);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* Adaptación a móviles */
@media(max-width: 650px) {
    body {
        padding: 22px 15px 40px;
    }

    header {
        padding: 30px 17px 22px;
        margin-bottom: 40px;
    }

    header::before {
        font-size: 27px;
        letter-spacing: 3px;
    }

    form {
        flex-direction: column;
        align-items: stretch;
    }

    input[type="file"],
    input[type="text"],
    select,
    input[type="submit"] {
        width: 100%;
    }

    main {
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr));
        gap: 32px;
    }

    main article {
        padding: 12px;
        border-width: 6px;
    }

    aside {
        padding: 15px;
    }
}
</style>
</head>

<body>

<header>

    <!-- Formulario para subir fotos -->
    <form action="?" method="POST" enctype="multipart/form-data">

        <input type="text" name="nombre_foto" id="nombre_foto" placeholder="Nombre de la foto">

        <input type="text" name="titulo_foto" placeholder="Título de la foto">

        <input type="text" name="tamaño_foto" id="tamaño_foto" placeholder="Tamaño de la foto">

        <select name="categoria">
            <!-- Desplegable de categorías -->
            <option value="">Selecciona una categoría</option>

            <?php
            $db = new SQLite3('fototeca.db');
            $resultado = $db->query("SELECT DISTINCT categoria FROM fotos");

            while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
                echo '<option value="'.$fila['categoria'].'">';
                echo $fila['categoria'];
                echo '</option>';
            }

            $db->close();
            ?>
        </select>

        <input type="file" name="archivo" id="archivo">
        <input type="submit" value="Guardar fotografía">

    </form>
</header>

<main>

    <?php
    // Conecta con la base de datos
    $db = new SQLite3('fototeca.db');
    $result = $db->query('SELECT * FROM fotos');

    while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
        echo
            "<article class='foto'>"
            . "<img src='subidas/" . $row['nombre_foto'] . "'>"
            . "<p>" . $row['titulo_foto'] . "</p>"
            . "<p>" . $row['categoria'] . "</p>"
            . "</article>";
    }

    $db->close();
    ?>

</main>

<aside>
    <div>
    </div>
</aside>

<script>

// Modal para ampliar las fotografías
let modal = document.querySelector("aside")
let imagenmodal = document.querySelector("aside div")
let imagenes = document.querySelectorAll("main img")

imagenes.forEach(function(imagen) {
    imagen.onclick = function() {
        modal.style.display = "flex"
        imagenmodal.innerHTML = '<img src="'+imagen.getAttribute("src")+'">'
    }
})

modal.onclick = function() {
    modal.style.display = "none"
}

// Rellenar automáticamente nombre y tamaño de la fotografía
let archivo = document.getElementById("archivo")

archivo.addEventListener("change", function() {
    let foto = archivo.files[0]

    if(foto) {
        document.getElementById("nombre_foto").value = foto.name

        let tamaño = (foto.size / 1024).toFixed(1)

        document.getElementById("tamaño_foto").value = tamaño + " KB"
    }
})

</script>

</body>
</html>
