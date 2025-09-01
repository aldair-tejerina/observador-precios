document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("form-precio");
  const precioInput = document.getElementById("precio");

  // Validación simple para que precio no sea negativo
  precioInput.addEventListener("input", () => {
    if (precioInput.value <= 0) {
      precioInput.style.borderColor = "red";
    } else {
      precioInput.style.borderColor = "green";
    }
  });

  // Validar que todos los campos requeridos estén completos antes de enviar
  form.addEventListener("submit", (e) => {
    if (!form.checkValidity()) {
      e.preventDefault();
      alert("⚠️ Completa todos los campos requeridos correctamente");
    }
  });
});
