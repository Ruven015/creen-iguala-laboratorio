<?php
session_start();
require "conexion.php";

// Inicializar intentos
if (!isset($_SESSION['intentos'])) {
    $_SESSION['intentos'] = 0;
}

// Bloqueo
if (isset($_SESSION['bloqueado_hasta']) && time() < $_SESSION['bloqueado_hasta']) {
    $_SESSION['error'] = "Sistema bloqueado. Intenta en unos segundos.";
    header("Location: login.php");
    exit();
}

$usuario = $_POST['usuario'];
$password = $_POST['password'];

// Buscar usuario
$sql = "SELECT * FROM usuarios WHERE usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $row = $result->fetch_assoc();

    // 🔐 VERIFICAR PASSWORD ENCRIPTADA
    if (password_verify($password, $row['password'])) {

        $_SESSION['usuario'] = $row['usuario'];
        $_SESSION['rol'] = $row['rol'];
        $_SESSION['idReferencia'] = $row['idReferencia'];

        $_SESSION['intentos'] = 0;
        unset($_SESSION['bloqueado_hasta']);

        // 🔑 AUTORIZACIÓN
        if ($row['rol'] === "admin") {
            header("Location: diseno1adm.php");
        } else {
            header("Location: diseno1noadmn.php");
        }
        exit();
    }
}

// ❌ ERROR LOGIN
$_SESSION['intentos']++;

if ($_SESSION['intentos'] >= 3) {
    $_SESSION['bloqueado_hasta'] = time() + 30;
    $_SESSION['error'] = "Demasiados intentos. Espera 30 segundos.";
    $_SESSION['intentos'] = 0;
} else {
    $_SESSION['error'] = "Datos incorrectos. Intento " . $_SESSION['intentos'] . "/3";
}

header("Location: login.php");
exit();
?>