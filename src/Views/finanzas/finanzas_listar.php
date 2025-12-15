<div class="container-fluid">

    <!-- Header: Título + Botón -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Finanzas</h2>

        <a href="index.php?r=finanzas/crear" class="btn btn-primary">
            Nuevo Gasto
        </a>
    </div>

    <!-- Tabla -->
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Descripción</th>
                <th>Obra</th>
                <th>Monto</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>

        <?php if (empty($gastos)): ?>
            <tr>
                <td colspan="6" class="text-center">
                    No hay gastos registrados
                </td>
            </tr>
        <?php endif; ?>

        <?php foreach ($gastos as $g): ?>
            <tr>
                <td><?= $g['id'] ?></td>
                <td><?= date('d-m-Y', strtotime($g['fecha'])) ?></td>
                <td><?= htmlspecialchars($g['descripcion']) ?></td>
                <td><?= htmlspecialchars($g['obra'] ?? '-') ?></td>
                <td class="text-end">
                    $<?= number_format($g['monto'], 0, ',', '.') ?>
                </td>
                <td class="text-center">
                    <a href="index.php?r=finanzas/editar&id=<?= $g['id'] ?>"
                    class="btn btn-sm btn-warning">
                        Editar
                    </a>

                    <a href="index.php?r=finanzas/borrar&id=<?= $g['id'] ?>"
                    class="btn btn-sm btn-danger"
                    onclick="return confirm('¿Eliminar este gasto?')">
                        Eliminar
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>


</div>
