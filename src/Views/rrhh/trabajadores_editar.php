<h2>Editar Trabajador</h2>

<form method="POST">

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" value="<?= $trabajador['nombre'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">RUT</label>
        <input type="text" name="rut" class="form-control" value="<?= $trabajador['rut'] ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Cargo</label>
        <input type="text" name="cargo" class="form-control" value="<?= $trabajador['cargo'] ?>" required>
    </div>

    <button class="btn btn-primary" type="submit">Guardar cambios</button>
    <a href="index.php?r=rrhh/trabajadores" class="btn btn-secondary">Cancelar</a>

</form>
