<?php

$db = mysqli_connect("localhost", "root", "", "sistema_estudiantes");

if (!$db) {
    echo "Error de conexión";
    exit;
}