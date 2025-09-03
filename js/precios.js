document.addEventListener('DOMContentLoaded', () => {
    const tiendaSelect = document.getElementById('tienda');
    const direccionInput = document.getElementById('direccion');

    tiendaSelect.addEventListener('change', () => {
        const selected = tiendaSelect.options[tiendaSelect.selectedIndex];
        direccionInput.value = selected.dataset.direccion || '';
    });

    const form = document.getElementById('form-precio');
    form.addEventListener('submit', (e) => {
        const precio = parseFloat(document.getElementById('precio').value);
        if (isNaN(precio) || precio <= 0) {
            alert("Ingresa un precio válido mayor que 0");
            e.preventDefault();
        }
    });
});
