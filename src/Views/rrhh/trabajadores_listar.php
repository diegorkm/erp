<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Trabajadores</h2>

    <a href="index.php?r=rrhh/trabajadores/crear" class="btn btn-primary">
        Añadir trabajador
    </a>
</div>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>RUT</th>
            <th>Cargo</th>
            <th>Teléfono</th>
            <th>Dirección</th>
            <th>Sueldo</th>
            <th>Activo</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
    <?php if (empty($trabajadores)): ?>
        <tr>
            <td colspan="9" class="text-center">No hay trabajadores registrados.</td>
        </tr>
    <?php endif; ?>

    <?php foreach ($trabajadores as $t): ?>
        <tr>
            <td><?= $t['id'] ?></td>
            <td><?= htmlspecialchars($t['nombre']) ?></td>
            <td><?= htmlspecialchars($t['rut'] ?? '') ?></td>
            <td><?= htmlspecialchars($t['cargo'] ?? '') ?></td>
            <td><?= htmlspecialchars($t['telefono'] ?? '') ?></td>
            <td><?= htmlspecialchars($t['direccion'] ?? '') ?></td>
            <td>$<?= number_format((float)($t['sueldo'] ?? 0), 0, ',', '.') ?></td>
            <td>
                <?= ((int)($t['activo'] ?? 1) === 1) ? 'Sí' : 'No' ?>
            </td>
            <td>
                <a class="btn btn-sm btn-warning" href="index.php?r=rrhh/trabajadores/editar&id=<?= $t['id'] ?>">Editar</a>
                <a class="btn btn-sm btn-danger"
                   href="index.php?r=rrhh/trabajadores/borrar&id=<?= $t['id'] ?>"
                   onclick="return confirm('¿Eliminar este trabajador?')">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
