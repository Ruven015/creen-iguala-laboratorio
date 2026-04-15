<?php
session_start();

// Redirección si ya inició sesión
if (isset($_SESSION['usuario'])) {

    if ($_SESSION['rol'] === "admin") {
        header("Location: diseno1adm.php");
    } else {
        header("Location: diseno1noadmn.php");
    }

    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login</title>

<link rel="stylesheet" href="iniciosesion.css">

</head>
<body>

<!-- LOGO ARRIBA -->
<div class="login-header">
    <img src="logo-cren.png" alt="CREN">
</div>

<!-- CONTENIDO -->
<div class="login-container">

    <div class="login-card">

        <h1>Iniciar sesión</h1>
        <p>Accede al sistema de laboratorio</p>

        <form action="auth.php" method="POST">

            <div class="input-group">
                <input type="text" name="usuario" required>
                <label>Usuario o matrícula</label>
            </div>

            <div class="input-group">
                <input type="password" name="password" required>
                <label>Contraseña</label>
            </div>

            <button type="submit">Entrar</button>

        </form>

        <!-- ERROR -->
        <?php
        if (isset($_SESSION['error'])) {
            echo "<div class='error-msg'>" . $_SESSION['error'] . "</div>";
            unset($_SESSION['error']);
        }
        ?>
        <?php
            if (isset($_SESSION['bloqueado'])) {
                $tiempo_restante = $_SESSION['bloqueado'] - time();

                if ($tiempo_restante > 0) {
                    echo "<div class='error-msg'>
                            Demasiados intentos. Intenta en <span id='contador'>$tiempo_restante</span> segundos
                        </div>";

                    echo "<script>
                        let tiempo = $tiempo_restante;
                        let contador = document.getElementById('contador');

                        let intervalo = setInterval(() => {
                            tiempo--;
                            contador.textContent = tiempo;

                            if (tiempo <= 0) {
                                clearInterval(intervalo);
                                location.reload();
                            }
                        }, 1000);
                    </script>";
                }
            }
        ?>

        
        <!-- FOOTER   <a href="#" class="forgot">¿Olvidaste tu contraseña?</a> -->
    </div>

</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-content">
        <div>
            <h4>CREN</h4>
            <p>Centro Regional de Educación Normal<br>Iguala de la Independencia</p>
        </div>

        <div>
            <h4>Enlaces</h4>
            <p>Moodle<br>Plataforma ISO<br>CIEES</p>
        </div>

        <div>
            <h4>Contacto</h4>
            <p>📞 488 887 0233<br>✉ cren@email.com</p>
        </div>
    </div>

    <div class="footer-bottom">
        © 2026 CREN Iguala | Sistema de laboratorio
    </div>
</footer>

</body>
</html>