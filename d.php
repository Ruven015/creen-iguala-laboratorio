<?php
include("conexion.php");

$usuario = "alumno3";
$password = password_hash("1234", PASSWORD_DEFAULT);
$rol = "usuario";
$idReferencia = 1;

$sql = "INSERT INTO usuarios (usuario, password, rol, idReferencia) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $usuario, $password, $rol, $idReferencia);
$stmt->execute();

echo "Usuario creado";
?>