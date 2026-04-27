<?php

require __DIR__ . '/includes/funciones.php';

$id = $_GET['id'];

eliminar_estudiante($id);

header("Location: index.php");

?>