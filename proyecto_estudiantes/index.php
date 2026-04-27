<?php
require __DIR__ . '/includes/funciones.php';

$resultado = obtener_estudiantes();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Sistema de Gestión de Estudiantes</title>
    <link rel="stylesheet" href="build/css/style.css?v=2">
</head>

<body>

    <header>

        <h1>Sistema de Gestión de Estudiantes</h1>

    </header>
    <div class="banner">
        <img src="build/img/upmp.png" alt="Banner educativo">
    </div>
    <div class="intro">
        <img src="build/img/estudiantes.avif" alt="Estudiantes">
        <p>
            <h2>Bienvenido al Sistema de Gestión de Estudiantes.</h2>
            <h2>Aquí podrás registrar, editar y administrar la información de los estudiantes.</h2>
        </p>
    </div>

    <nav>

        <a href="crear.php">Agregar estudiante</a>

    </nav>

    <div class="container">

        <table border="1">

            <tr>

                <th>ID</th>
                <th>Nombre</th>
                <th>Matrícula</th>
                <th>Carrera</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Semestre</th>
                <th>Promedio</th>
                <th>Acciones</th>

            </tr>

            <?php while ($fila = mysqli_fetch_assoc($resultado)) : ?>

                <tr>

                    <td><?php echo $fila['id']; ?></td>
                    <td><?php echo $fila['nombre']; ?></td>
                    <td><?php echo $fila['matricula']; ?></td>
                    <td><?php echo $fila['carrera']; ?></td>
                    <td><?php echo $fila['correo']; ?></td>
                    <td><?php echo $fila['telefono']; ?></td>
                    <td><?php echo $fila['semestre']; ?></td>
                    <td><?php echo $fila['promedio']; ?></td>

                    <td>

                        <a href="editar.php?id=<?php echo $fila['id']; ?>">Editar</a>

                        <a href="eliminar.php?id=<?php echo $fila['id']; ?>">Eliminar</a>

                    </td>

                </tr>

            <?php endwhile; ?>

        </table>

    </div>

</body>
<footer class="footer">
    <img src="build/img/123.png" alt="Universidad">
    <p>Sistema de Gestión de Estudiantes - 2026</p>
</footer>

</html>