<div class="d-flex justify-content-between mb-3">
    <h2>Productos</h2>
    <a href="index.php?r=productos/crear" class="btn btn-primary">Nuevo Producto</a>
</div>

<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Stock</th>
        <th>Proveedor</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($productos as $p): ?>
    <tr>
        <td><?= $p['id'] ?></td>
        <td><?= $p['nombre'] ?></td>
        <td><?= number_format($p['precio'], 0, ',', '.') ?></td>
        <td><?= $p['stock'] ?></td>
        <td><?= $p['tienda_id'] ?></td>
        <td>
            <a class="btn btn-warning btn-sm" href="index.php?r=productos/editar&id=<?= $p['id'] ?>">Editar</a>
            <a class="btn btn-danger btn-sm" href="index.php?r=productos/borrar&id=<?= $p['id'] ?>">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
