<?php

// ===========================================================
//      CONEXIÓN CON LA BASE DE DATOS DEL PROYECTO SVP
// ===========================================================

// En esta parte defino los datos que voy a utilizar
// para conectarme a la base de datos de mi proyecto.
$host = "127.0.0.1";
$puerto = "3306";
$usuario = "root";
$clave = "";
$base_datos = "svp";

// Aquí creo la conexión entre PHP y la base de datos.
// Estoy utilizando MySQLi porque me permite trabajar
// de una manera sencilla con la base de datos de mi proyecto.
$conn = new mysqli(
    $host,
    $usuario,
    $clave,
    $base_datos,
    $puerto
);

// En este punto verifico si la conexión tuvo algún problema.
// Si ocurre un error, detengo la ejecución y muestro
// el mensaje para poder identificar qué está fallando.
if ($conn->connect_error) {

    die("Error en la conexión con la base de datos: "
        . $conn->connect_error);
}

// Finalmente, establezco UTF-8 para asegurar que los datos
// de mi sistema se manejen correctamente, especialmente
// cuando contienen tildes, ñ u otros caracteres especiales.
$conn->set_charset("utf8mb4");

?>