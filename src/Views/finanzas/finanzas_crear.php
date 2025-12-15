<h2>Nuevo Gasto</h2>

<form method="POST" action="index.php?r=finanzas/crear">

    <div class="mb-3">
        <label>Descripción</label>
        <input type="text" name="descripcion" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Obra</label>
        <select name="obra_id" class="form-select" required>
            <option value="">Seleccione obra</option>
            <?php foreach ($obras as $o): ?>
                <option value="<?= $o['id'] ?>">
                    <?= htmlspecialchars($o['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Monto</label>
        <input type="number" name="monto" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Fecha</label>
        <input type="date" name="fecha" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Categoría</label>
        <input type="text" name="categoria" class="form-control">
    </div>

    <button class="btn btn-success">Guardar</button>
    <a href="index.php?r=finanzas" class="btn btn-secondary">Volver</a>
</form>
