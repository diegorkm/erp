<h2>Crear Producto</h2>

<form method="POST">

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Precio</label>
        <input type="number" step="0.01" name="precio" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Stock</label>
        <input type="number" name="stock" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Proveedor (tienda)</label>
        <select name="tienda_id" class="form-control">
            <option value="">Sin proveedor</option>
            <?php foreach ($tiendas as $t): ?>
                <option value="<?= $t['id'] ?>"><?= $t['nombre'] ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <button class="btn btn-primary">Guardar</button>
    <a href="index.php?r=productos" class="btn btn-secondary">Cancelar</a>
</form>
