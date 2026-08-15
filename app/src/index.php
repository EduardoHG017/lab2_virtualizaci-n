<?php
$host = "db";
$user = "usuario";
$password = "clave";
$database = "empresa";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error de conexion: " . $conn->connect_error);
}

echo "<h1>Conexion exitosa a MySQL</h1>";

$result = $conn->query("SELECT id, nombre, correo FROM usuarios");

echo "<table border='1' cellpadding='6'>";
echo "<tr><th>ID</th><th>Nombre</th><th>Correo</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>{$row['id']}</td><td>{$row['nombre']}</td><td>{$row['correo']}</td></tr>";
}
echo "</table>";

$conn->close();
