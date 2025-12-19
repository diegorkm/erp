<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Obras</h2>

    <a href="index.php?r=obras/form" class="btn btn-primary">
        Nueva Obra
    </a>
</div>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th style="width: 60px;">ID</th>
            <th>Nombre</th>
            <th>Ubicación</th>
            <th style="width: 140px;">Estado</th>
            <th style="width: 420px;">Acciones</th>
        </tr>
    </thead>

    <tbody>
    <?php if (empty($obras)): ?>
        <tr>
            <td colspan="5" class="text-center">
                No hay obras registradas.
            </td>
        </tr>
    <?php endif; ?>

    <?php foreach ($obras as $o): ?>
        <tr>
            <td><?= $o['id'] ?></td>
            <td><?= htmlspecialchars($o['nombre']) ?></td>
            <td><?= htmlspecialchars($o['ubicacion']) ?></td>
            <td><?= htmlspecialchars($o['estado']) ?></td>
            <td>

                <!-- Añadir materiales -->
                <a
                    href="index.php?r=obras/detalle&id=<?= $o['id'] ?>"
                    class="btn btn-sm btn-success me-1"
                >
                    Añadir materiales
                </a>

                <!-- Listar materiales -->
                <a
                    href="index.php?r=obras/materiales&id=<?= $o['id'] ?>"
                    class="btn btn-sm btn-info me-1"
                >
                    Materiales
                </a>

                <!-- Editar obra -->
                <a
                    href="index.php?r=obras/form&id=<?= $o['id'] ?>"
                    class="btn btn-sm btn-warning me-1"
                >
                    Editar
                </a>

                <!-- Eliminar obra -->
                <a
                    href="index.php?r=obras/borrar&id=<?= $o['id'] ?>"
                    class="btn btn-sm btn-danger"
                    onclick="return confirm('¿Eliminar esta obra?')"
                >
                    Eliminar
                </a>

            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
