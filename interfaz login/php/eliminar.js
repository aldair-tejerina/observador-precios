function mostrarToast(mensaje, tipo = "success", duracion = 3000) {
  const toast = document.getElementById("toast");
  toast.textContent = mensaje;
  toast.className = "toast show";
  if (tipo === "error") toast.classList.add("error");

  setTimeout(() => {
    toast.classList.remove("show");
  }, duracion);
}

const modal = document.getElementById("confirm-modal");
const confirmYes = document.getElementById("confirm-yes");
const confirmNo = document.getElementById("confirm-no");
let eliminarId = null;

document.querySelectorAll(".btn.eliminar").forEach(btn => {
  btn.addEventListener("click", function(e) {
    e.preventDefault();
    eliminarId = this.dataset.id; // guardamos el ID
    modal.style.display = "flex";  // mostramos modal
  });
});

confirmNo.addEventListener("click", () => {
  modal.style.display = "none";
  eliminarId = null;
});

confirmYes.addEventListener("click", () => {
  modal.style.display = "none";
  if (eliminarId) {
    fetch(`categorias.php?eliminar=${eliminarId}`, { method: "GET" })
      .then(response => {
        if (response.ok) {
          mostrarToast("✅ Categoría eliminada", "success");
          setTimeout(() => location.reload(), 1200);
        } else {
          mostrarToast("❌ Error al eliminar", "error");
        }
      })
      .catch(() => mostrarToast("❌ Error de conexión", "error"));
  }
});
