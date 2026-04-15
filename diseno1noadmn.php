<?php
session_start();
require "conexion.php";

// 🔐 PROTECCIÓN
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== "alumno") {
    header("Location: login.php");
    exit();
}

// 👤 DATOS DEL ALUMNO
$id = $_SESSION['idReferencia'];

$sqlAlumno = "SELECT nombre, apellidos FROM alumno WHERE idAlumno = ?";
$stmt = $conn->prepare($sqlAlumno);
$stmt->bind_param("i", $id);
$stmt->execute();
$resAlumno = $stmt->get_result();
$alumno = $resAlumno->fetch_assoc();

// 📦 MATERIALES
$materiales = $conn->query("SELECT * FROM material");

// 📄 MIS PRÉSTAMOS
$sqlPrestamos = "
SELECT m.nombre, p.fecha_devolucion 
FROM prestamo p
JOIN material m ON p.idMaterial = m.idMaterial
WHERE p.idAlumno = ? AND p.estado='activo'
";

$stmt2 = $conn->prepare($sqlPrestamos);
$stmt2->bind_param("i", $id);
$stmt2->execute();
$misPrestamos = $stmt2->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>CREN UI Propuesta</title>
<link rel="stylesheet" href="styles1.css">
</head>

<body>

<!-- 🔥 BIENVENIDA -->
<div id="welcome-card" style="
    position:fixed;
    top:80px;
    left:50%;
    transform:translateX(-50%);
    background:white;
    padding:15px 25px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
    z-index:9999;
    display:none;
">
    Bienvenido, <?= $alumno['nombre']; ?> 👋
</div>

<!-- NAVBAR -->
<header class="navbar">
    <div class="nav-container">

        <div class="logo">
            <img src="logo-cren.png" alt="CREN">
        </div>

        <div class="menu"></div>

        <div class="usuario">
            <img src="logo-cren.png" alt="Usuario">
        </div>

        <form action="logout.php" method="POST" style="position:absolute; top:10px; right:20px;">
            <button type="submit" class="logout-btn">Cerrar sesión</button>
        </form>

    </div>
</header>

<div class="overlay"></div>

<main class="container">

<!-- TÍTULO -->
<section class="hero">
    <h1 style="font-size: 43px;">Sistema de Laboratorio</h1>
    <p style="font-size: 20px;">Consulta y solicita material fácilmente</p>
</section>

<!-- BUSCADOR -->
<section class="search">
    <div class="search-container">
        <input type="text" placeholder="🔍  Buscar material...">
    </div>
</section>

<br>
<!-- MATERIALES -->
<div style="
    display:flex;
    gap:20px;
    overflow-x:auto;
    padding:30px;
">

<?php while ($row = $materiales->fetch_assoc()): ?>

    <div style="
        min-width:260px;
        background:white;
        border-radius:16px;
        padding:20px;
        box-shadow:0 10px 25px rgba(0,0,0,0.1);
        flex-shrink:0;
        transition:0.3s;
    ">

        <h3><?= $row['nombre'] ?></h3>
        <p>Disponible: <?= $row['cantidad'] ?></p>

        <?php if ($row['cantidad'] > 0): ?>
            <button style="
                width:100%;
                margin-top:10px;
                padding:10px;
                border:none;
                border-radius:10px;
                background:#3b5c7a;
                color:white;
                cursor:pointer;
            ">
                Solicitar
            </button>
        <?php else: ?>
            <button disabled style="
                width:100%;
                margin-top:10px;
                padding:10px;
                border:none;
                border-radius:10px;
                background:#ccc;
            ">
                Sin stock
            </button>
        <?php endif; ?>

    </div>

<?php endwhile; ?>

</div>

<!-- MIS PRÉSTAMOS -->
<section class="loans">
    <h2>Mis préstamos</h2>

    <?php while ($p = $misPrestamos->fetch_assoc()): ?>
        <div class="loan-item">
            <p><strong><?= $p['nombre'] ?></strong></p>
            <span>Entrega: <?= date("d M", strtotime($p['fecha_devolucion'])) ?></span>
        </div>
    <?php endwhile; ?>

</section>

</main>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-container">

        <div>
            <h4>CREN</h4>
            <p>Centro Regional de Educación Normal</p>
            <p>Iguala de la Independencia</p>
        </div>

        <div>
            <h4>Enlaces</h4>
            <p>Moodle</p>
            <p>Plataforma ISO</p>
            <p>CIEES</p>
        </div>

        <div>
            <h4>Contacto</h4>
            <p>📞 488 887 0233</p>
            <p>✉️ cren@email.com</p>
        </div>

    </div>

    <div class="footer-bottom">
        © 2026 CREN Iguala | Sistema de laboratorio
    </div>
</footer>

<!-- 🔥 JS BIENVENIDA -->
<script>
window.onload = function () {
    var card = document.getElementById("welcome-card");
    if (!card) return;

    card.style.display = "block";

    setTimeout(function () {
        card.style.display = "none";
    }, 3000);
};
</script>

<script src="script.js"></script>

</body>
</html>