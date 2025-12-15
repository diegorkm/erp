<h2>Editar Gasto</h2>

<form method="POST" action="index.php?r=finanzas/editar&id=<?= $gasto['id'] ?>">

    <input type="hidden" name="id" value="<?= $gasto['id'] ?>">

    <!-- DESCRIPCIÓN -->
    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <input
            type="text"
            name="descripcion"
            class="form-control"
            value="<?= htmlspecialchars($gasto['descripcion']) ?>"
            required
        >
    </div>

    <!-- OBRA -->
    <div class="mb-3">
        <label class="form-label">Obra</label>
        <select name="obra_id" class="form-select" required>
            <option value="">Seleccione obra</option>

            <?php foreach ($obras as $o): ?>
                <option value="<?= $o['id'] ?>"
                    <?= ($gasto['obra_id'] == $o['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($o['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- MONTO -->
    <div class="mb-3">
        <label class="form-label">Monto</label>
        <input
            type="number"
            name="monto"
            class="form-control"
            value="<?= $gasto['monto'] ?>"
            required
        >
    </div>

    <!-- FECHA -->
    <div class="mb-3">
        <label class="form-label">Fecha</label>
        <input
            type="date"
            name="fecha"
            class="form-control"
            value="<?= $gasto['fecha'] ?>"
            required
        >
    </div>

    <!-- CATEGORÍA -->
    <div class="mb-3">
        <label class="form-label">Categoría</label>
        <input
            type="text"
            name="categoria"
            class="form-control"
            value="<?= htmlspecialchars($gasto['categoria'] ?? '') ?>"
        >
    </div>

    <!-- BOTONES -->
    <button type="submit" class="btn btn-success">
        Actualizar
    </button>

    <a href="index.php?r=finanzas" class="btn btn-secondary">
        Volver
    </a>

</form>
