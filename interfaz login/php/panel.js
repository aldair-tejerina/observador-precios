function abrirEditar(id, nombre) {
    document.getElementById('id_categoria').value = id;
    document.getElementById('nombre_categoria_edit').value = nombre;
    document.getElementById('panel-editar').classList.add('abierto');
}

function cerrarEditar() {
    document.getElementById('panel-editar').classList.remove('abierto');
}

