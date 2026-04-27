<?php

require __DIR__ . '/includes/funciones.php';
require __DIR__ . '/includes/database.php';

$id = $_GET['id'];

$sql = "SELECT * FROM estudiantes WHERE id = $id";
$resultado = mysqli_query($db, $sql);
$estudiante = mysqli_fetch_assoc($resultado);


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    editar_estudiante($_POST);

    header("Location: index.php");
}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Editar Estudiante</title>

    <link rel="stylesheet" href="build/css/style.css">

</head>

<body>

    <nav>
        <a href="index.php">Inicio</a>
    </nav>

    <div class="container">

        <h2>Editar Estudiante</h2>

        <form method="POST">

            <input type="hidden" name="id" value="<?php echo $estudiante['id']; ?>">

            <input name="nombre" value="<?php echo $estudiante['nombre']; ?>">

            <input name="matricula" value="<?php echo $estudiante['matricula']; ?>">

            <input name="carrera" value="<?php echo $estudiante['carrera']; ?>">

            <input name="correo" value="<?php echo $estudiante['correo']; ?>">

            <input name="telefono" value="<?php echo $estudiante['telefono']; ?>">

            <input name="direccion" value="<?php echo $estudiante['direccion']; ?>">

            <input type="date" name="fecha_nacimiento" value="<?php echo $estudiante['fecha_nacimiento']; ?>">

            <input name="semestre" value="<?php echo $estudiante['semestre']; ?>">

            <input name="promedio" value="<?php echo $estudiante['promedio']; ?>">

            <select name="estado">

                <option value="Activo">Activo</option>
                <option value="Inactivo">Inactivo</option>

            </select>

            <button>Actualizar</button>

        </form>

    </div>

</body>

</html>