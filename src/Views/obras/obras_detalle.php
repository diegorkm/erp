<form action="index.php?r=obras/addMaterial" method="POST" class="mb-4">

    <input type="hidden" name="obra_id" value="<?= $obra['id'] ?>">

    <div class="mb-3">
        <label class="form-label">Producto</label>
        <select name="producto_id" class="form-control" required>
            <option value="">Seleccione un producto</option>
            <?php foreach ($productos as $p): ?>
                <option value="<?= $p['id'] ?>"><?= $p['nombre'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Cantidad</label>
        <input type="number" name="cantidad" step="0.01" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Costo total</label>
        <input type="number" name="costo" step="0.01" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Fecha</label>
        <input type="date" name="fecha" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Observaciones</label>
        <textarea name="observaciones" class="form-control"></textarea>
    </div>

    <button type="submit" class="btn btn-success">Añadir Material</button>
</form>
