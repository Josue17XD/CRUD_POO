<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario de Artículos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h2>Visualización de Inventario</h2>

    <div class="buttons-group">
        <button id="btnAgregar" type="button" class="btn-primary">Agregar</button>
        <button id="btnEditar" type="button" class="btn-primary">Editar</button>
        <button id="btnEliminar" type="button" class="btn-primary">Eliminar</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Fecha Adquisición</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody id="tablaDatos">

            <tr>
                
            </tr>
        </tbody>
    </table>

    <dialog id="modalAcademico">
        <h3>Datos del Artículo</h3>
        <form id="formAcademico">

            <label>ID</label>
            <input type="text" id="id" name="descripcion " required>
           
            <label>Descripción:</label>
            <input type="text" name="descripcion" required>

            <label>Fecha de Adquisición:</label>
            <input type="date" name="fecha_adquisicion" required>

            <label>Cantidad:</label>
            <input type="number" name="cantidad" required>

            <label>Precio:</label>
            <input type="number" step="0.01" name="precio" required>

            <div class="modal-buttons">
                <button type="button" class="btn-close" onclick="document.getElementById('modalActivo').close()">Cancelar</button>
                <button type="submit" class="btn-primary">Guardar</button>
            </div>
        </form>
    </dialog>

</body>
</html>