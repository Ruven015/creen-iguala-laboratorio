const items = document.querySelectorAll(".menu-item");
const dropdown = document.querySelector(".dropdown");
const overlay = document.querySelector(".overlay");

items.forEach(item => {
    item.addEventListener("mouseenter", () => {
        dropdown.style.display = "block";
        overlay.classList.add("active");
    });
});

overlay.addEventListener("mouseenter", () => {
    dropdown.style.display = "none";
    overlay.classList.remove("active");
});

dropdown.addEventListener("mouseleave", () => {
    dropdown.style.display = "none";
    overlay.classList.remove("active");
});

let intentos = 0;
let bloqueado = false;

// Simulación (luego conectamos a BD)
const usuarios = [
    { user: "admin", pass: "1234", rol: "admin" },
    { user: "alumno", pass: "1234", rol: "alumno" }
];

document.getElementById("loginForm").addEventListener("submit", function(e) {
    e.preventDefault();

    if (bloqueado) {
        mostrarMensaje("Sistema bloqueado. Intenta en unos segundos.", "error");
        return;
    }

    const userInput = document.getElementById("user").value.trim();
    const passInput = document.getElementById("password").value;

    const usuario = usuarios.find(u => u.user === userInput);

    // 🔐 IDENTIFICACIÓN
    if (!usuario) {
        errorLogin("Usuario no existe");
        return;
    }

    // 🔐 AUTENTICACIÓN
    if (usuario.pass !== passInput) {
        errorLogin("Contraseña incorrecta");
        return;
    }

    // 🔐 AUTORIZACIÓN
    mostrarMensaje("Acceso correcto", "success");

    setTimeout(() => {
        if (usuario.rol === "admin") {
            window.location.href = "diseno1adm.html";
        } else {
            window.location.href = "diseno1noadmn.html";
        }
    }, 1000);

});

function errorLogin(mensaje) {
    intentos++;

    mostrarMensaje(`${mensaje} (Intento ${intentos}/3)`, "error");

    if (intentos >= 3) {
        bloqueado = true;
        mostrarMensaje("Demasiados intentos. Espera 30 segundos.", "error");

        setTimeout(() => {
            intentos = 0;
            bloqueado = false;
            mostrarMensaje("Ya puedes intentar de nuevo", "success");
        }, 30000);
    }
}

function mostrarMensaje(texto, tipo) {
    let mensaje = document.getElementById("mensaje");

    if (!mensaje) {
        mensaje = document.createElement("div");
        mensaje.id = "mensaje";
        document.querySelector(".login-card").appendChild(mensaje);
    }

    mensaje.innerText = texto;
    mensaje.className = tipo;
}
// ===== MENSAJE BIENVENIDA =====
// ===== BIENVENIDA SEGURA =====
// ===== BIENVENIDA FINAL =====
document.addEventListener("DOMContentLoaded", function () {

    const card = document.getElementById("welcome-card");

    if (!card) return;

    // mostrar
    card.style.opacity = "1";

    // ocultar después
    setTimeout(() => {
        card.style.opacity = "0";
    }, 3000);

});