<h2>Nuevo Trabajador</h2>

<form method="POST" action="index.php?r=rrhh/trabajadores/crear">

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">RUT</label>
        <input type="text" name="rut" class="form-control" placeholder="Ej: 12.345.678-9">
    </div>

    <div class="mb-3">
        <label class="form-label">Cargo</label>
        <input type="text" name="cargo" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Dirección</label>
        <input type="text" name="direccion" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Sueldo</label>
        <input type="number" step="0.01" name="sueldo" class="form-control" value="0">
    </div>

    <div class="mb-3">
        <label class="form-label">Activo</label>
        <select name="activo" class="form-select">
            <option value="1" selected>Activo</option>
            <option value="0">Inactivo</option>
        </select>
    </div>

    <button class="btn btn-success">Guardar</button>
    <a href="index.php?r=rrhh/trabajadores" class="btn btn-secondary">Volver</a>
</form>
