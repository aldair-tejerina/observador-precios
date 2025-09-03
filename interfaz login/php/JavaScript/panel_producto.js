// Panel de edición
function abrirEditarProducto(id, nombre) {
  document.getElementById("id_producto").value = id;
  document.getElementById("nombre_producto_edit").value = nombre;
  document.getElementById("panel-editar").classList.add("abierto");
}

function cerrarEditarProducto() {
  document.getElementById("panel-editar").classList.remove("abierto");
}
