document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("modal-producto");
    const btnAgregar = document.getElementById("btn-agregar");
    const spanClose = document.querySelector(".close");
    const form = document.getElementById("form-producto");

    btnAgregar.onclick = () => {
        form.reset();
        document.getElementById("modal-title").textContent = "Agregar Producto";
        modal.style.display = "block";
    };
    spanClose.onclick = () => modal.style.display = "none";
    window.onclick = e => { if(e.target == modal) modal.style.display = "none"; }

    form.addEventListener("submit", e => {
        e.preventDefault();
        const formData = new FormData(form);
        fetch("productos_crud.php", { method:"POST", body: formData })
        .then(res => res.json())
        .then(data => {
            alert(data.msg);
            if(data.success) location.reload();
        });
    });

    // Editar producto
    document.querySelectorAll(".editar").forEach(btn => {
        btn.onclick = () => {
            const tr = btn.closest("tr");
            document.getElementById("id_producto").value = tr.dataset.id;
            document.getElementById("nombreProducto").value = tr.children[0].textContent;
            document.getElementById("descripcion").value = tr.children[1].textContent;
            document.getElementById("unidadMedida").value = tr.children[2].textContent;
            document.getElementById("idCategoria").value = [...tr.parentElement.parentElement.querySelectorAll('select option')]
                .find(opt => opt.textContent === tr.children[3].textContent).value;
            document.getElementById("modal-title").textContent = "Editar Producto";
            modal.style.display = "block";
        };
    });

    // Eliminar producto
    document.querySelectorAll(".eliminar").forEach(btn => {
        btn.onclick = () => {
            if(confirm("¿Desea eliminar este producto?")) {
                const id = btn.closest("tr").dataset.id;
                fetch("productos_crud.php", { method:"POST", body: new URLSearchParams({id_producto:id, action:"delete"}) })
                .then(res=>res.json())
                .then(data => { alert(data.msg); if(data.success) location.reload(); });
            }
        };
    });
});
