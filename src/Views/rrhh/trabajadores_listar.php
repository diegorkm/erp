<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Trabajadores</h2>
    <a href="index.php?r=rrhh/trabajadores/crear" class="btn btn-primary">Añadir trabajador</a>
</div>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>RUT</th>
            <th>Cargo</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($trabajadores as $t): ?>
        <tr>
            <td><?= $t['id'] ?></td>
            <td><?= $t['nombre'] ?></td>
            <td><?= $t['rut'] ?></td>
            <td><?= $t['cargo'] ?></td>
            <td>
                <a href="index.php?r=rrhh/trabajadores/editar&id=<?= $t['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                <a href="index.php?r=rrhh/trabajadores/borrar&id=<?= $t['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
