<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Tiendas</h2>
    <a href="index.php?r=compras/tiendas/crear" class="btn btn-primary">Nueva tienda</a>
</div>

<table class="table table-striped">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($tiendas as $t): ?>
    <tr>
        <td><?= $t['id'] ?></td>
        <td><?= $t['nombre'] ?></td>
        <td>
            <a href="index.php?r=compras/tiendas/items&id=<?= $t['id'] ?>" class="btn btn-sm btn-info">Items</a>
            <a href="index.php?r=compras/tiendas/editar&id=<?= $t['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
            <a href="index.php?r=compras/tiendas/borrar&id=<?= $t['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
