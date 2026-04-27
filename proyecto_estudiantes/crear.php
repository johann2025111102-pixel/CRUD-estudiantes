<?php

require __DIR__ . '/includes/funciones.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    insertar_estudiante($_POST);

    header("Location: index.php");
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Agregar Estudiante</title>

    <link rel="stylesheet" href="build/css/style.css">

    <script src="build/js/validations.js"></script>

</head>

<body>

    <nav>
        <a href="index.php">Inicio</a>
    </nav>

    <div class="container">

        <h2>Registrar Estudiante</h2>

        <form method="POST" onsubmit="return validarFormulario()">

            <input name="nombre" placeholder="Nombre completo" required>

            <input name="matricula" placeholder="Matrícula" required>

            <input name="carrera" placeholder="Carrera" required>

            <input name="correo" placeholder="Correo electrónico" required>

            <input name="telefono" placeholder="Teléfono">

            <input name="direccion" placeholder="Dirección">

            <input type="date" name="fecha_nacimiento">

            <input type="number" name="semestre" placeholder="Semestre">

            <input type="number" step="0.01" name="promedio" placeholder="Promedio">

            <select name="estado">

                <option value="Activo">Activo</option>

                <option value="Inactivo">Inactivo</option>

            </select>

            <button>Guardar</button>

        </form>

    </div>

</body>

</html>