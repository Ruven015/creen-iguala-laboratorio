<?php
session_start();
require "conexion.php";

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== "admin") {
    header("Location: login.php");
    exit();
}

// ===== FUNCION TIEMPO =====
function tiempo($fecha) {
    $diff = time() - strtotime($fecha);

    if ($diff < 3600) {
        $m = floor($diff / 60);
        return ($m <= 1) ? "Hace 1 min" : "Hace $m min";
    }

    if ($diff < 86400) {
        $h = floor($diff / 3600);
        return ($h == 1) ? "Hace 1 hora" : "Hace $h horas";
    }

    $d = floor($diff / 86400);
    return ($d == 1) ? "Hace 1 día" : "Hace $d días";
}

// ===== KPIs =====
$materiales = $conn->query("SELECT COUNT(*) total FROM material")->fetch_assoc()['total'];
$activos = $conn->query("SELECT COUNT(*) total FROM prestamo WHERE estado='activo'")->fetch_assoc()['total'];
$danados = $conn->query("SELECT COUNT(*) total FROM material WHERE estado='danado'")->fetch_assoc()['total'];
$pendientes = $activos;

// ===== ACTIVIDAD =====
$actividad = $conn->query("
SELECT m.nombre, p.estado, p.fecha
FROM prestamo p
JOIN material m ON p.idMaterial = m.idMaterial
ORDER BY p.fecha DESC
LIMIT 5
");

// ===== ALERTAS =====
$noDevueltos = $activos;
$porVencer = $conn->query("
SELECT COUNT(*) total FROM prestamo 
WHERE estado='activo' 
AND fecha_devolucion <= DATE_ADD(NOW(), INTERVAL 2 DAY)
")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>CREN UI Propuesta</title>
<link rel="stylesheet" href="stylesadm.css">
</head>
<body>
    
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
    Bienvenido, <?= $_SESSION['usuario']; ?> 👋
</div>
<header class="navbar">
    <div class="nav-container">

        <div class="logo">
            <img src="logo-cren.png" alt="CREN">
        </div>

        <div class="menu">
            <div class="menu-item">Inicio</div>
            <div class="menu-item">Préstamos</div>
            <div class="menu-item">Inventario</div>
            <div class="menu-item">Reportes</div>
            <div class="menu-item">Usuarios</div>
        </div>

        <form action="logout.php" method="POST" style="position:absolute; top:20px; right:20px;">
            <button type="submit" class="logout-btn">Cerrar sesión</button>
        </form>
    </div>
</header>

<div class="overlay"></div>

<!-- DROPDOWN (NO TOCADO) -->
<div class="dropdown">
    <div class="dropdown-inner">

        <div class="dropdown-column">
            <h3>Gestión</h3>
            <p class="main">Registrar préstamo</p>
            <p class="sub">Préstamo rápido</p>
            <p class="sub">Préstamo programado</p>
        </div>

        <div class="dropdown-column">
            <h3>Inventario</h3>
            <p class="main">Consultar inventario</p>
            <p class="sub">Material disponible</p>
            <p class="sub">Material dañado</p>
        </div>

        <div class="dropdown-column">
            <h3>Historial</h3>
            <p class="main">Movimientos</p>
            <p class="sub">Entradas</p>
            <p class="sub">Salidas</p>
        </div>

    </div>
</div>

<main class="container">

<section class="hero">
    <h1>Panel de Control</h1>
    <p>Gestión del laboratorio en tiempo real</p>
</section>



<!-- CARDS -->
<section class="stats">

    <div class="stat-card">
        <h3>Materiales</h3>
        <p><?= $materiales ?> disponibles</p>
    </div>

    <div class="stat-card">
        <h3>Préstamos activos</h3>
        <p><?= $activos ?> en curso</p>
    </div>

    <div class="stat-card">
        <h3>Pendientes</h3>
        <p><?= $pendientes ?> por devolver</p>
    </div>

    <div class="stat-card alert">
        <h3>Incidencias</h3>
        <p><?= $danados ?> materiales dañados</p>
    </div>

</section>

<!-- BOTONES -->
<section class="actions">
    <button>Registrar préstamo</button>
    <button>Registrar devolución</button>
    <button>Agregar material</button>
    <button>Generar reporte</button>
</section>

<!-- DASHBOARD -->
<section class="dashboard">

<div class="panel">
    <h2>Actividad reciente</h2>

    <?php while($row = $actividad->fetch_assoc()): ?>
        <div class="item">
            <p><?= $row['nombre'] ?> → <?= $row['estado'] ?></p>
            <span><?= tiempo($row['fecha']) ?></span>
        </div>
    <?php endwhile; ?>

</div>

<div class="panel">
    <h2>Alertas</h2>

    <div class="alert-item">
        ⚠️ <?= $noDevueltos ?> materiales no devueltos
    </div>

    <div class="alert-item">
        ⚠️ <?= $danados ?> equipos dañados
    </div>

    <div class="alert-item">
        ⚠️ <?= $porVencer ?> préstamos próximos a vencer
    </div>

</div>

</section>

<!-- 🔥 GRAFICA -->
<section class="panel" style="margin:20px;">
    <h2>Resumen de préstamos</h2>
    <canvas id="grafica" height="100"></canvas>
</section>

</main>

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

<!-- CHART -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('grafica');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Activos', 'Devueltos', 'Dañados'],
        datasets: [{
            label: 'Estado',
            data: [<?= $activos ?>, 5, <?= $danados ?>],
        }]
    }
});
</script>

<script src="scriptadm.js"></script>
<script>
window.onload = function () {

    var card = document.getElementById("welcome-card");

    if (!card) {
        alert("No existe el welcome-card");
        return;
    }

    // mostrar
    card.style.display = "block";

    // ocultar
    setTimeout(function () {
        card.style.display = "none";
    }, 3000);

};
</script>
</body>
</html>