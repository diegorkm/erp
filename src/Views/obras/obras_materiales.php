<h2>Materiales usados – <?= htmlspecialchars($obra['nombre']) ?></h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Fecha</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($materiales)): ?>
            <tr>
                <td colspan="3" class="text-center">No hay materiales registrados</td>
            </tr>
        <?php endif; ?>

        <?php foreach ($materiales as $m): ?>
            <tr>
                <td><?= htmlspecialchars($m['producto']) ?></td>
                <td><?= $m['cantidad'] ?></td>
                <td><?= $m['fecha'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<a href="index.php?r=obras" class="btn btn-secondary">Volver</a>
