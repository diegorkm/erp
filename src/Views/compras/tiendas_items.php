<h2>Items de <?= $tienda['nombre'] ?></h2>

<form method="POST" action="index.php?r=compras/tiendas/items/add">
    <input type="hidden" name="tienda_id" value="<?= $tienda['id'] ?>">

    <div class="row g-2 mb-3">
        <div class="col-md-7">
            <select name="producto_id" class="form-control" required>
                <option value="">Seleccione un producto</option>
                <?php foreach ($productos as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= $p['nombre'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <input type="number" step="0.01" name="precio" class="form-control" placeholder="Precio proveedor" required>
        </div>
        <div class="col-md-2">
            <button class="btn btn-success w-100">Guardar</button>
        </div>
    </div>
</form>

<table class="table table-bordered">
    <tr>
        <th>Producto</th>
        <th>Precio</th>
        <th>Acción</th>
    </tr>

    <?php foreach ($items as $i): ?>
    <tr>
        <td><?= $i['producto'] ?></td>
        <td><?= number_format($i['precio'], 0, ',', '.') ?></td>
        <td>
            <a href="index.php?r=compras/tiendas/items/borrar&id=<?= $i['id'] ?>&tienda_id=<?= $tienda['id'] ?>"
               class="btn btn-sm btn-danger">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
