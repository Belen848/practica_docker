<?php

$host = "mysql";
$user = "usuario";
$password = "usuario123";
$database = "pruebadocker";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "<h1>Conexión exitosa a MySQL desde PHP</h1>";

$sql = "CREATE TABLE IF NOT EXISTS personas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50)
)";

$conn->query($sql);

$conn->query("INSERT INTO personas(nombre) VALUES ('Ana')");

$resultado = $conn->query("SELECT * FROM personas");

echo "<h2>Datos almacenados:</h2>";

while($fila = $resultado->fetch_assoc()) {
    echo "ID: " . $fila["id"] . " - Nombre: " . $fila["nombre"] . "<br>";
}

$conn->close();

?>