// validaciones.js

// Función para validar longitud mínima y cambiar color
function validarCampo(input, min) {
  input.addEventListener('input', () => {
    if (input.value.length < min) {
      input.style.borderColor = 'red';
    } else {
      input.style.borderColor = 'green';
    }
  });
}

// Función para validar formato de correo
function validarEmail(input) {
  const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  let mensaje = input.nextElementSibling.querySelector('.mensaje-error');
  if (!mensaje) {
    mensaje = document.createElement('span');
    mensaje.classList.add('mensaje-error');
    mensaje.style.color = 'red';
    mensaje.style.fontSize = '12px';
    input.parentNode.appendChild(mensaje);
  }

  input.addEventListener('input', () => {
    if (!regex.test(input.value)) {
      input.style.borderColor = 'red';
      mensaje.textContent = 'Correo no válido';
    } else {
      input.style.borderColor = 'green';
      mensaje.textContent = '';
    }
  });
}

// ---------------- REGISTRO ----------------
validarCampo(document.getElementById('contrasena'), 8);
validarCampo(document.getElementById('celular'), 8);
validarEmail(document.getElementById('correo'));

// ---------------- LOGIN ----------------
validarCampo(document.getElementById('pass-login'), 8);
validarEmail(document.getElementById('correo-login'));

// ---------------- Mostrar login si es necesario ----------------
if (window.mostrarLogin) {
  document.getElementById('tab-log').checked = true;
}
document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("formPrecios");

    form.addEventListener("submit", (e) => {
        const precio = form.precio.value;
        const tienda = form.tienda.value.trim();

        if (isNaN(precio) || precio <= 0) {
            alert("⚠️ El precio debe ser un número mayor a 0");
            e.preventDefault();
        }

        if (tienda.length < 2) {
            alert("⚠️ La tienda es obligatoria y debe tener más de 2 caracteres");
            e.preventDefault();
        }
    });
});
