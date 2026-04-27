<?php

/* Obtener estudiantes */

function obtener_estudiantes()
{

    try {

        require 'database.php';

        $sql = "SELECT * FROM estudiantes";

        $consulta = mysqli_query($db, $sql);

        return $consulta;
    } catch (\Throwable $th) {

        var_dump($th);
    }
}
/* Insertar estudiante */

function insertar_estudiante($datos)
{

    try {

        require 'database.php';

        $sql = "INSERT INTO estudiantes
        (nombre, matricula, carrera, correo, telefono, direccion, fecha_nacimiento, semestre, promedio, estado)
        VALUES
        ('$datos[nombre]', '$datos[matricula]', '$datos[carrera]', '$datos[correo]', '$datos[telefono]', '$datos[direccion]', '$datos[fecha_nacimiento]', '$datos[semestre]', '$datos[promedio]', '$datos[estado]')";

        mysqli_query($db, $sql);
    } catch (\Throwable $th) {

        var_dump($th);
    }
}
/* Editar estudiante */

function editar_estudiante($datos)
{

    try {

        require 'database.php';

        $id = $datos['id'];

        $sql = "UPDATE estudiantes SET
nombre='$datos[nombre]',
matricula='$datos[matricula]',
carrera='$datos[carrera]',
correo='$datos[correo]',
telefono='$datos[telefono]',
direccion='$datos[direccion]',
fecha_nacimiento='$datos[fecha_nacimiento]',
semestre='$datos[semestre]',
promedio='$datos[promedio]',
estado='$datos[estado]'
WHERE id=$id";

        mysqli_query($db, $sql);
    } catch (\Throwable $th) {

        var_dump($th);
    }
}
/* Eliminar estudiante */

function eliminar_estudiante($id)
{

    try {

        require 'database.php';

        $sql = "DELETE FROM estudiantes WHERE id = $id";

        mysqli_query($db, $sql);
    } catch (\Throwable $th) {

        var_dump($th);
    }
}
