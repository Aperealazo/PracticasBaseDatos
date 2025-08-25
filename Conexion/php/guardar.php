<?php
require_once "conexion.php";
if ($_SERVER["REQUEST_METHOD"] = "POST") {
$nombre = trim($_POST["nombre"]);
$apellido = trim($_POST["apellido"]);
if ($nombre !=="" && $apellido != "") {
$stmt = $conn->prepare("INSERT INTO alumnos (nombre, apellido) VALUES (?, ?)");
$stmt->bind_param("ss", $nombre, $apellido);
if ($stmt->execute()) {
echo "Registro guardado con éxito.";
} else {
echo "Error al guardar:".$conn->error;
}
$stmt->close();
} else {
echo "Completa todos los campos.";
}
}
$conn->close();
?>