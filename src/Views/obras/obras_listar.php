<div class="d-flex justify-content-between mb-3">
    <h2>Obras</h2>
    <a href="index.php?r=obras/form" class="btn btn-primary">Nueva Obra</a>
</div>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Comuna</th>
            <th>Dirección</th>
            <th>Cliente</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
    <?php if (!empty($obras)): ?>
        <?php foreach ($obras as $o): ?>
        <tr>
            <td><?= $o['id'] ?></td>
            <td><?= $o['nombre'] ?></td>
            <td><?= $o['comuna'] ?></td>
            <td><?= $o['direccion'] ?></td>
            <td><?= $o['cliente'] ?></td>
            <td><?= $o['estado'] ?></td>
            <td>
                <a class="btn btn-sm btn-info" href="index.php?r=obras/detalle&id=<?= $o["id"] ?>">Ver</a>
                <a class="btn btn-sm btn-warning" href="index.php?r=obras/form&id=<?= $o["id"] ?>">Editar</a>
                <a class="btn btn-sm btn-danger" href="index.php?r=obras/borrar&id=<?= $o["id"] ?>">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="5" class="text-center">No hay obras registradas.</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>
