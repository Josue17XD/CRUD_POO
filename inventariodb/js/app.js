let id; // Guardará el idproducto seleccionado
let process;

document.addEventListener('DOMContentLoaded', () => {
    cargar_registros();

    // Evento para seleccionar una fila de la tabla
    document.getElementById('academicoTable').addEventListener("click", (e) => {
        const fila = e.target.closest('tr');
        if(fila && fila.parentElement.tagName !== "THEAD") {
            id = fila.dataset.id; // Guarda el idproducto
            
            document.querySelectorAll('#academicoTable tbody tr').forEach(tr => tr.style.background = '');
            fila.style.background = 'rgb(179, 222, 235)';
        }
    });

    // Evento para enviar el formulario
    document.addEventListener('submit', (e) => { 
        e.preventDefault(); 
        
        if (process === 'new') {
            guardar();
        } else if (process === 'update') {
            actualizar();
        }
    });

    document.getElementById('btnAgregar').addEventListener('click', () => {
        process = 'new';
        document.getElementById('formAcademia').reset(); 
        document.getElementById("modalAcademico").showModal();
    });

    document.getElementById('btnCancelar').addEventListener('click', () => {
        document.getElementById("modalAcademico").close();
    });

    document.getElementById('btnEditar').addEventListener('click', () => {
        if(id) {
            process = "update";
            editar();
        } else {
            alert("Debe seleccionar el registro a editar.");
        }
    });

    document.getElementById('btnEliminar').addEventListener('click', () => {
        eliminar();
    });
});

function cargar_registros() {
    fetch('cargar_registros.php') 
    .then(response => response.json())
    .then(data => {
        let body = '';
        for (let i = 0; i < data.length; i++) {
            body += `
                <tr data-id="${data[i].idproducto}">
                    <td>${data[i].idproducto}</td>
                    <td>${data[i].descripcion}</td>
                    <td>${data[i].fecha_adquisicion}</td>
                    <td>${data[i].cantidad}</td>
                    <td>$${data[i].precio}</td>
                    <td>$${data[i].total}</td>
                </tr>
            `;
        }
        document.getElementById('data').innerHTML = body;
    });
}

// --- AQUÍ ESTÁ LA ADAPTACIÓN EXCLUSIVA DE LOS FORMULARIOS ---

function guardar() {
    // Captura los datos del formulario de inventario
    const fd = new FormData(document.getElementById('formAcademia'));

    fetch('guardar.php', {
        method: 'POST',
        body: fd
    })
    .then(response => response.json())
    .then(data => {
        id = null;
        document.getElementById("modalAcademico").close();
        cargar_registros();
    });
}

function editar() {
    const fd = new FormData();
    fd.append('id', id);
    
    fetch('edit.php', {
        method: 'POST',
        body: fd
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('id').value = data.id
        document.getElementById('descripcion').value = data.descripcion;
        document.getElementById('fecha_adquisicion').value = data.fecha_adquisicion;
        document.getElementById('cantidad').value = data.cantidad;
        document.getElementById('precio').value = data.precio;
        
        document.getElementById("modalAcademico").showModal();
    });
}

function actualizar() {
    const fd = new FormData(document.getElementById('formAcademia'));
    fd.append('id', id); 

    fetch('editar.php', {
        method: 'POST',
        body: fd
    })
    .then(response => response.json())
    .then(data => {
        id = null;
        document.getElementById("modalAcademico").close();
        cargar_registros();
    });
}

function eliminar() {
    if(id) {
        if(confirm("¿Está seguro de eliminar el registro?")) {
            const fd = new FormData();
            fd.append('id', id);
            
            fetch('eliminar.php', {
                method: 'POST',
                body: fd
            })
            .then(response => response.json())
            .then(data => {
                id = null;
                cargar_registros();
            });
        }
    } else {
        alert("Debe seleccionar el registro a eliminar.");
    }
}