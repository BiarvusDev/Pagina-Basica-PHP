<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Unidad Educativa</title>
</head>
<body>

    <h1>Unidad Educativa</h1>

    <!-- Menú de navegación (GET) -->
    <nav>
        <a href="index.php?seccion=Inicio">Inicio</a> |
        <a href="index.php?seccion=Unidades">Unidades</a> |
        <a href="index.php?seccion=Contacto">Contacto</a>
    </nav>

    <hr>

    <!-- Sección seleccionada por GET -->
    <h2>Sección seleccionada:</h2>

    <?php
        if (isset($_GET['seccion'])) {
            echo "<p>Usted seleccionó la sección: <strong>" . $_GET['seccion'] . "</strong></p>";
        } else {
            echo "<p>No se ha seleccionado ninguna sección.</p>";
        }
    ?>

    <hr>

    <!-- Formulario de contacto (POST) -->
    <h2>Formulario de Contacto</h2>

    <form method="POST" action="index.php">
        <label>Nombre:</label><br>
        <input type="text" name="nombre"><br><br>

        <label>Correo electrónico:</label><br>
        <input type="email" name="correo"><br><br>

        <input type="submit" value="Enviar">
    </form>

    <hr>

    <!-- Mostrar datos enviados por POST -->
    <h2>Datos enviados:</h2>

    <?php
        if (isset($_POST['nombre']) && isset($_POST['correo'])) {
            $nombre = $_POST['nombre'];
            $correo = $_POST['correo'];

            echo "<p><strong>Nombre:</strong> $nombre</p>";
            echo "<p><strong>Correo electrónico:</strong> $correo</p>";
        } else {
            echo "<p>No se han enviado datos aún.</p>";
        }
    ?>

</body>
</html>
